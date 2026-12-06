<?php

use App\Services\BookingException;
use App\Services\BookingService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\DomainFixtures;

/**
 * Integration test: booking + reservasi stok (PRD 12.1 & 12.2).
 *
 * @internal
 */
final class BookingServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use DomainFixtures;

    protected $namespace = 'App';
    protected $refresh   = true;

    private BookingService $svc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->svc = new BookingService();
    }

    public function testQuoteTotalIsPriceTimesQtyPlusAdminFee(): void
    {
        [, , $ev, $tc] = $this->scenario(['price' => 250000]);

        $q = $this->svc->quote($ev, [$tc => 2]);

        $this->assertSame(500000.0, $q['subtotal']);
        $this->assertSame((float) config('Tiketin')->adminFee, $q['admin_fee']);
        $this->assertSame(500000.0 + config('Tiketin')->adminFee, $q['total']); // PRD 11.1 (contoh: 500.000 + 5.000 = 505.000)
    }

    public function testCreateReservesStockAndSnapshotsPrice(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['price' => 100000]);

        $b = $this->svc->create($cus, $ev, [$tc => 3], [$tc => [['name' => 'A'], ['name' => 'B'], ['name' => 'C']]]);

        $this->assertSame('pending', $b['status']);
        $this->assertSame(3, (int) $this->stock($tc)['reserved_qty']);
        $item = $this->db->table('booking_items')->where('booking_id', $b['id'])->get()->getRowArray();
        $this->assertSame(100000.0, (float) $item['unit_price']);

        // Harga tiket berubah kemudian -> snapshot di booking tidak berubah (PRD 8.3)
        $this->db->table('ticket_categories')->where('id', $tc)->update(['price' => 999999]);
        $item = $this->db->table('booking_items')->where('booking_id', $b['id'])->get()->getRowArray();
        $this->assertSame(100000.0, (float) $item['unit_price']);
    }

    public function testSoldOutTicketCannotBeBooked(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['quota' => 2]);
        $this->svc->create($cus, $ev, [$tc => 2], []);

        $this->expectException(BookingException::class);
        $this->expectExceptionMessage('habis');
        $this->svc->create($cus, $ev, [$tc => 1], []);
    }

    public function testCannotRequestMoreThanRemainingStock(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['quota' => 3]);
        $this->svc->create($cus, $ev, [$tc => 2], []); // sisa 1

        try {
            $this->svc->create($cus, $ev, [$tc => 2], []);
            $this->fail('Seharusnya ditolak');
        } catch (BookingException $e) {
            $this->assertStringContainsString('tidak mencukupi (sisa 1)', $e->getMessage());
        }
        $this->assertSame(2, (int) $this->stock($tc)['reserved_qty']); // tidak berubah
    }

    public function testFailedBookingLeavesStockUntouched(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['quota' => 5]);

        try {
            $this->svc->create($cus, $ev, [$tc => 9], []);
            $this->fail('Seharusnya ditolak');
        } catch (BookingException) {
        }

        $this->assertSame(0, (int) $this->stock($tc)['reserved_qty']);
        $this->assertSame(0, $this->db->table('bookings')->countAllResults());
    }

    public function testMaxPerOrderIsEnforced(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['quota' => 50, 'max_per_order' => 2]);

        $this->expectException(BookingException::class);
        $this->expectExceptionMessage('maksimal 2');
        $this->svc->create($cus, $ev, [$tc => 3], []);
    }

    public function testSalePeriodIsEnforced(): void
    {
        [, $cus, $ev, $tc] = $this->scenario(['sale_end' => date('Y-m-d H:i:s', strtotime('-1 hour'))]);

        $this->expectException(BookingException::class);
        $this->svc->create($cus, $ev, [$tc => 1], []);
    }

    public function testUnpublishedAndPastEventsCannotBeBooked(): void
    {
        [$org, $cus] = $this->scenario();

        $draft = $this->makeEvent($org, ['status' => 'draft']);
        $tcD   = $this->makeTicket($draft);
        $past  = $this->makeEvent($org, ['event_date' => date('Y-m-d', strtotime('-1 day'))]);
        $tcP   = $this->makeTicket($past);

        foreach ([[$draft, $tcD], [$past, $tcP]] as [$e, $t]) {
            try {
                $this->svc->create($cus, $e, [$t => 1], []);
                $this->fail('Seharusnya ditolak');
            } catch (BookingException) {
                $this->assertSame(0, (int) $this->stock($t)['reserved_qty']);
            }
        }
    }

    public function testTicketFromAnotherEventIsRejected(): void
    {
        [$org, $cus, $ev] = $this->scenario();
        $other = $this->makeTicket($this->makeEvent($org));

        $this->expectException(BookingException::class);
        $this->svc->create($cus, $ev, [$other => 1], []);
    }

    public function testCancelReleasesReservedStock(): void
    {
        [, $cus, $ev, $tc] = $this->scenario();
        $b = $this->svc->create($cus, $ev, [$tc => 4], []);

        $this->assertTrue($this->svc->cancel($b['booking_code'], $cus));

        $this->assertSame(0, (int) $this->stock($tc)['reserved_qty']);
        $this->assertSame('cancelled', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
        // Pembatalan kedua tidak mengurangi stok lagi
        $this->assertFalse($this->svc->cancel($b['booking_code'], $cus));
        $this->assertSame(0, (int) $this->stock($tc)['reserved_qty']);
    }

    public function testCannotCancelSomeoneElsesBooking(): void
    {
        [, $cus, $ev, $tc] = $this->scenario();
        $b      = $this->svc->create($cus, $ev, [$tc => 1], []);
        $intruder = $this->makeUser('customer');

        $this->expectException(BookingException::class);
        $this->svc->cancel($b['booking_code'], $intruder);
    }

    public function testExpireOverdueReleasesStockAndMarksExpired(): void
    {
        [, $cus, $ev, $tc] = $this->scenario();
        $late  = $this->svc->create($cus, $ev, [$tc => 2], []);
        $fresh = $this->svc->create($cus, $ev, [$tc => 1], []);
        $this->db->table('bookings')->where('id', $late['id'])->update(['expired_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);

        $this->assertSame(1, $this->svc->expireOverdue());

        $this->assertSame('expired', $this->db->table('bookings')->where('id', $late['id'])->get()->getRowArray()['status']);
        $this->assertSame('pending', $this->db->table('bookings')->where('id', $fresh['id'])->get()->getRowArray()['status']);
        $this->assertSame(1, (int) $this->stock($tc)['reserved_qty']);
    }

    public function testBookingExpiresAfterConfiguredMinutes(): void
    {
        [, $cus, $ev, $tc] = $this->scenario();
        $b = $this->svc->create($cus, $ev, [$tc => 1], []);

        $minutes = (strtotime($b['expired_at']) - strtotime($b['booking_date'])) / 60;
        $this->assertEqualsWithDelta(config('Tiketin')->bookingExpiryMinutes, $minutes, 0.1);
    }
}
