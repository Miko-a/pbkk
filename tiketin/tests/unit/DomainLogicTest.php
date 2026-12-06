<?php

use App\Services\PaymentService;
use App\Services\QRCodeService;
use App\Services\ReportService;
use App\Services\TicketService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Unit test murni (tanpa database): perhitungan stok, status penjualan, helper format, token QR.
 * PRD 12.1: "Penghitungan stok dan harga", "Generate tiket dan QR Code".
 *
 * @internal
 */
final class DomainLogicTest extends CIUnitTestCase
{
    // ---- Stok (PRD 8.4: Available = Quota - Reserved - Sold)

    public function testAvailableIsQuotaMinusReservedAndSold(): void
    {
        $this->assertSame(7, TicketService::available(['quota' => 10, 'reserved_qty' => 2, 'sold_qty' => 1]));
    }

    public function testAvailableNeverGoesNegative(): void
    {
        $this->assertSame(0, TicketService::available(['quota' => 5, 'reserved_qty' => 4, 'sold_qty' => 3]));
    }

    public function testSaleStateOpenWhenActiveInPeriodWithStock(): void
    {
        $tc = ['status' => 'active', 'quota' => 10, 'reserved_qty' => 0, 'sold_qty' => 0, 'sale_start' => '2026-01-01 00:00:00', 'sale_end' => '2026-12-31 23:59:59'];
        $this->assertSame('open', TicketService::saleState($tc, '2026-06-01 12:00:00'));
    }

    public function testSaleStatesUpcomingClosedSoldoutInactive(): void
    {
        $base = ['status' => 'active', 'quota' => 10, 'reserved_qty' => 0, 'sold_qty' => 0, 'sale_start' => '2026-06-01 00:00:00', 'sale_end' => '2026-06-30 23:59:59'];
        $this->assertSame('upcoming', TicketService::saleState($base, '2026-05-31 23:59:59'));
        $this->assertSame('closed', TicketService::saleState($base, '2026-07-01 00:00:00'));
        $this->assertSame('soldout', TicketService::saleState(['quota' => 4, 'reserved_qty' => 1, 'sold_qty' => 3] + $base, '2026-06-10 00:00:00'));
        $this->assertSame('inactive', TicketService::saleState(['status' => 'inactive'] + $base, '2026-06-10 00:00:00'));
    }

    public function testSaleStateWithoutPeriodIsAlwaysOpen(): void
    {
        $tc = ['status' => 'active', 'quota' => 3, 'reserved_qty' => 0, 'sold_qty' => 0, 'sale_start' => null, 'sale_end' => null];
        $this->assertSame('open', TicketService::saleState($tc));
    }

    // ---- QR Code (PRD 11.4)

    public function testQrTokenIsRandom256BitHex(): void
    {
        $a = QRCodeService::newToken();
        $b = QRCodeService::newToken();
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $a);
        $this->assertNotSame($a, $b);
    }

    public function testQrCodeIsSvgDataUriWithoutGd(): void
    {
        $uri = (new QRCodeService())->dataUri(QRCodeService::newToken());
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $uri);
        $this->assertStringContainsString('<svg', base64_decode(substr($uri, strlen('data:image/svg+xml;base64,'))));
    }

    // ---- Callback gateway: tanda tangan (PRD 11.5)

    public function testSignatureIsDeterministicHmacSha256(): void
    {
        $svc = new PaymentService();
        $raw = '{"a":1}';
        $this->assertSame(hash_hmac('sha256', $raw, config('Tiketin')->gatewaySecret), $svc->sign($raw));
        $this->assertNotSame($svc->sign($raw), $svc->sign('{"a":2}'));
    }

    // ---- Helper tampilan

    public function testRupiahFormat(): void
    {
        $this->assertSame('Rp505.000', rupiah(505000));
        $this->assertSame('Rp0', rupiah(0));
        $this->assertSame('Rp1.250.000', rupiah('1250000.00'));
    }

    public function testTanggalIndonesia(): void
    {
        $this->assertSame('6 Desember 2026', tgl('2026-12-06'));
        $this->assertSame('6 Des 2026', tgl('2026-12-06', true));
        $this->assertSame('-', tgl(null));
        $this->assertSame('6 Desember 2026, 13:05', waktu('2026-12-06 13:05:00'));
    }

    public function testSlugify(): void
    {
        $this->assertSame('pesta-rakyat-surabaya-fest-2027', slugify('Pesta Rakyat Surabaya Fest 2027!'));
        $this->assertSame('acara', slugify('???'));
    }

    public function testStatusBadgeEscapesUnknownStatus(): void
    {
        $html = status_badge('<script>x</script>');
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('Lunas', status_badge('paid'));
    }

    public function testReportFormatters(): void
    {
        $this->assertSame('Rp15.000', ReportService::format(15000, 'money'));
        $this->assertSame('1.234', ReportService::format(1234, 'int'));
        $this->assertSame('87,5%', ReportService::format(87.5, 'percent'));
        $this->assertSame('-', ReportService::format(null, 'money'));
        $this->assertSame('QRIS', ReportService::format('qris', 'method'));
    }

    public function testEveryReportTypeIsRegistered(): void
    {
        foreach (['events', 'sales', 'payments', 'revenue', 'categories', 'participants', 'attendance'] as $type) {
            $this->assertArrayHasKey($type, ReportService::TYPES);
        }
    }
}
