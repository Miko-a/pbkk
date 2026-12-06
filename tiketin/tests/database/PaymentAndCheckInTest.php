<?php

use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\QRCodeService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\DomainFixtures;

/**
 * Integration test: callback pembayaran -> e-ticket -> check-in (PRD 11.4, 11.5, 12.2).
 *
 * @internal
 */
final class PaymentAndCheckInTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use DomainFixtures;

    protected $namespace = 'App';
    protected $refresh   = true;

    private PaymentService $pay;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pay = new PaymentService();
    }

    /** @return array{0:array,1:array,2:int,3:int,4:int} [booking, payment, eventId, ticketId, customerId] */
    private function pendingPayment(int $qty = 2, array $ticket = []): array
    {
        [, $cus, $ev, $tc] = $this->scenario($ticket);
        $names   = array_map(static fn ($i) => ['name' => 'Peserta ' . ($i + 1), 'email' => ''], range(0, $qty - 1));
        $booking = (new BookingService())->create($cus, $ev, [$tc => $qty], [$tc => $names]);

        return [$booking, $this->makePayment($booking), $ev, $tc, $cus];
    }

    // ---------------------------------------------------------------- callback

    public function testInvalidSignatureIsRejectedAndLogged(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw]   = $this->signedCallback($p, $b['booking_code']);

        $res = $this->pay->handleCallback($raw, 'tanda-tangan-palsu');

        $this->assertSame(401, $res['http']);
        $this->assertSame('pending', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
        $log = $this->db->table('payment_logs')->get()->getRowArray();
        $this->assertSame(0, (int) $log['signature_valid']);
        $this->assertNull($log['gateway_event_id']); // event id palsu tidak boleh memblokir event asli
    }

    public function testMissingSignatureIsRejected(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw]   = $this->signedCallback($p, $b['booking_code']);

        $this->assertSame(401, $this->pay->handleCallback($raw, null)['http']);
    }

    public function testAmountMismatchIsRejected(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code'], ['amount' => 1000.0]);

        $this->assertSame(422, $this->pay->handleCallback($raw, $sig)['http']);
        $this->assertSame('pending', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
    }

    public function testOrderMismatchIsRejected(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw, $sig] = $this->signedCallback($p, 'BK-LAIN');

        $this->assertSame(422, $this->pay->handleCallback($raw, $sig)['http']);
    }

    public function testStaleTimestampIsRejectedAsReplay(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code'], ['timestamp' => time() - 3600]);

        $this->assertSame(400, $this->pay->handleCallback($raw, $sig)['http']);
    }

    public function testUnknownReferenceIsRejected(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code'], ['payment_reference' => 'PAY-TIDAKADA']);

        $this->assertSame(404, $this->pay->handleCallback($raw, $sig)['http']);
    }

    public function testValidCallbackPaysBookingMovesStockAndIssuesTickets(): void
    {
        [$b, $p, , $tc] = $this->pendingPayment(2);
        [$raw, $sig]    = $this->signedCallback($p, $b['booking_code']);

        $res = $this->pay->handleCallback($raw, $sig);

        $this->assertSame(200, $res['http']);
        $this->assertSame('paid', $res['status']);
        $this->assertSame('paid', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
        $this->assertSame('paid', $this->db->table('payments')->where('id', $p['id'])->get()->getRowArray()['payment_status']);
        $s = $this->stock($tc);
        $this->assertSame([0, 2], [(int) $s['reserved_qty'], (int) $s['sold_qty']]); // reserved -> sold (PRD 8.4)

        $tickets = $this->db->table('e_tickets')->get()->getResultArray();
        $this->assertCount(2, $tickets);
        $this->assertSame(['Peserta 1', 'Peserta 2'], array_column($tickets, 'attendee_name'));
        $this->assertSame(['valid'], array_values(array_unique(array_column($tickets, 'status'))));
        foreach ($tickets as $t) {
            $this->assertMatchesRegularExpression('/^TKT-[A-F0-9]{10}$/', $t['ticket_code']);
            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $t['qr_token']);
        }
        $this->assertCount(2, array_unique(array_column($tickets, 'qr_token'))); // token unik per tiket
    }

    public function testReplayedCallbackIsIdempotent(): void
    {
        [$b, $p, , $tc] = $this->pendingPayment(2);
        [$raw, $sig]    = $this->signedCallback($p, $b['booking_code']);

        $this->pay->handleCallback($raw, $sig);
        $again = $this->pay->handleCallback($raw, $sig);

        $this->assertSame('duplicate', $again['status']);
        $this->assertSame(2, $this->db->table('e_tickets')->countAllResults());
        $this->assertSame(2, (int) $this->stock($tc)['sold_qty']);
    }

    public function testSecondPaidCallbackWithNewEventIdDoesNotDuplicateTickets(): void
    {
        [$b, $p, , $tc] = $this->pendingPayment(1);
        [$r1, $s1] = $this->signedCallback($p, $b['booking_code']);
        [$r2, $s2] = $this->signedCallback($p, $b['booking_code']); // event id berbeda
        $this->pay->handleCallback($r1, $s1);

        $res = $this->pay->handleCallback($r2, $s2);

        $this->assertSame('duplicate', $res['status']);
        $this->assertSame(1, $this->db->table('e_tickets')->countAllResults());
        $this->assertSame(1, (int) $this->stock($tc)['sold_qty']);
    }

    public function testFailedCallbackKeepsBookingPendingForRetry(): void
    {
        [$b, $p] = $this->pendingPayment();
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code'], ['status' => 'failed']);

        $this->pay->handleCallback($raw, $sig);

        $this->assertSame('failed', $this->db->table('payments')->where('id', $p['id'])->get()->getRowArray()['payment_status']);
        $this->assertSame('pending', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
        // Pelanggan boleh mencoba metode lain
        $this->assertSame('pending', $this->makePayment($b, 'va_bca')['payment_status']);
    }

    public function testDatabaseAllowsOnlyOneSuccessfulPaymentPerBooking(): void
    {
        [$b, $p] = $this->pendingPayment();
        $this->db->table('payments')->where('id', $p['id'])->update(['payment_status' => 'paid']);

        $this->expectException(\Throwable::class); // unique index uq_payments_one_paid_per_booking
        $this->db->table('payments')->insert(['booking_id' => $b['id'], 'amount' => 1, 'payment_status' => 'paid']);
    }

    public function testLatePaymentReReservesStockWhenStillAvailable(): void
    {
        [$b, $p, , $tc] = $this->pendingPayment(2, ['quota' => 10]);
        $this->db->table('bookings')->where('id', $b['id'])->update(['expired_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);
        (new BookingService())->expireOverdue();
        $this->assertSame(0, (int) $this->stock($tc)['reserved_qty']);
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code']);

        $res = $this->pay->handleCallback($raw, $sig);

        $this->assertSame('paid', $res['status']);
        $this->assertSame('paid', $this->db->table('bookings')->where('id', $b['id'])->get()->getRowArray()['status']);
        $this->assertSame(2, (int) $this->stock($tc)['sold_qty']);
    }

    public function testLatePaymentWithNoStockIsRefundedNotOversold(): void
    {
        [$b, $p, $ev, $tc, $cus] = $this->pendingPayment(2, ['quota' => 2]);
        $this->db->table('bookings')->where('id', $b['id'])->update(['expired_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);
        (new BookingService())->expireOverdue();
        (new BookingService())->create($cus, $ev, [$tc => 2], []); // orang lain mengambil stoknya
        [$raw, $sig] = $this->signedCallback($p, $b['booking_code']);

        $res = $this->pay->handleCallback($raw, $sig);

        $this->assertSame('late_refund', $res['status']);
        $this->assertSame('refunded', $this->db->table('payments')->where('id', $p['id'])->get()->getRowArray()['payment_status']);
        $this->assertSame(0, $this->db->table('e_tickets')->countAllResults());
        $s = $this->stock($tc);
        $this->assertLessThanOrEqual((int) $s['quota'], (int) $s['reserved_qty'] + (int) $s['sold_qty']);
    }

    public function testCannotPayAnExpiredBooking(): void
    {
        [$b] = $this->pendingPayment();
        $this->db->table('bookings')->where('id', $b['id'])->update(['expired_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);

        $this->expectException(\App\Services\BookingException::class);
        $this->makePayment($b, 'va_bni');
    }

    public function testManualVerificationPaysBookingAndIssuesTickets(): void
    {
        [$b, $p] = $this->pendingPayment(1);

        $res = $this->pay->markPaidManually((int) $p['id']);

        $this->assertSame('paid', $res['result']);
        $this->assertSame(1, $this->db->table('e_tickets')->countAllResults());
    }

    // ---------------------------------------------------------------- check-in

    /** @return array{0:string,1:int,2:int,3:int} [qrToken, eventId, officerId, bookingId] */
    private function paidTicket(): array
    {
        [$b, $p, $ev] = $this->pendingPayment(1);
        [$raw, $sig]  = $this->signedCallback($p, $b['booking_code']);
        $this->pay->handleCallback($raw, $sig);
        $token = $this->db->table('e_tickets')->get()->getRowArray()['qr_token'];

        return [$token, $ev, $this->makeUser('officer'), (int) $b['id']];
    }

    public function testCheckInSucceedsOnceThenReuseIsRejected(): void
    {
        [$token, $ev, $off] = $this->paidTicket();
        $qr = new QRCodeService();

        $first = $qr->checkIn($token, $ev, $off);
        $this->assertTrue($first['ok']);
        $this->assertSame('used', $this->db->table('e_tickets')->get()->getRowArray()['status']);

        $second = $qr->checkIn($token, $ev, $off);
        $this->assertFalse($second['ok']);
        $this->assertSame('used', $second['code']);

        $log = array_column($this->db->table('check_ins')->get()->getResultArray(), 'status');
        $this->assertSame(['success', 'rejected'], $log);
    }

    public function testCheckInAcceptsManualTicketCode(): void
    {
        [, $ev, $off] = $this->paidTicket();
        $code = $this->db->table('e_tickets')->get()->getRowArray()['ticket_code'];

        $this->assertTrue((new QRCodeService())->checkIn(strtolower($code), $ev, $off)['ok']);
    }

    public function testCheckInRejectsUnknownToken(): void
    {
        [, $ev, $off] = $this->paidTicket();

        $r = (new QRCodeService())->checkIn(str_repeat('a', 64), $ev, $off);
        $this->assertSame('not_found', $r['code']);
        $this->assertSame(0, $this->db->table('check_ins')->countAllResults());
    }

    public function testCheckInRejectsTicketForAnotherEvent(): void
    {
        [$token, , $off] = $this->paidTicket();
        $otherEvent = $this->makeEvent($this->makeUser('organizer'));

        $r = (new QRCodeService())->checkIn($token, $otherEvent, $off);
        $this->assertSame('wrong_event', $r['code']);
        $this->assertSame('valid', $this->db->table('e_tickets')->get()->getRowArray()['status']);
    }

    public function testCheckInRejectsUnpaidBookingAndCancelledTicket(): void
    {
        [$token, $ev, $off, $bookingId] = $this->paidTicket();
        $qr = new QRCodeService();

        $this->db->table('e_tickets')->update(['status' => 'cancelled']);
        $this->assertSame('cancelled', $qr->checkIn($token, $ev, $off)['code']);

        $this->db->table('e_tickets')->update(['status' => 'valid']);
        $this->db->table('bookings')->where('id', $bookingId)->update(['status' => 'refunded']);
        $this->assertSame('unpaid', $qr->checkIn($token, $ev, $off)['code']);
    }
}
