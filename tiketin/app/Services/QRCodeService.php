<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/**
 * QR Code tiket + validasi hasil scan (PRD 11.4).
 *
 * QR menyimpan token acak 256-bit (qr_token), bukan nomor urut. Token diverifikasi
 * di server, terikat ke satu tiket, dan check-in dilakukan atomik.
 */
class QRCodeService
{
    /** Token acak yang sulit ditebak (64 karakter hex). */
    public static function newToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /** QR sebagai data-URI SVG (tanpa ekstensi GD). Bisa dipakai di <img> maupun dompdf. */
    public function dataUri(string $content): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64'    => true,
            'eccLevel'        => EccLevel::M,
            'addQuietzone'    => true,
            'quietzoneSize'   => 2,
            'drawLightModules' => false,
        ]);

        return (new QRCode($options))->render($content);
    }

    /**
     * Validasi hasil scan dan lakukan check-in secara atomik.
     *
     * @param string $input    isi QR (qr_token) atau kode tiket yang diketik manual
     * @param int    $eventId  acara yang sedang dijaga petugas
     * @param int    $officerId
     *
     * @return array{ok:bool, code:string, message:string, ticket?:array}
     */
    public function checkIn(string $input, int $eventId, int $officerId): array
    {
        $input = trim($input);
        if ($input === '' || strlen($input) > 128) {
            return $this->fail('invalid', 'QR Code kosong atau tidak valid.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $t = $db->query(
                'SELECT et.id, et.ticket_code, et.attendee_name, et.attendee_email, et.status AS ticket_status,
                        b.status AS booking_status, b.booking_code, e.id AS event_id, e.event_name, tc.ticket_name
                   FROM e_tickets et
                   JOIN booking_items bi ON bi.id = et.booking_item_id
                   JOIN bookings b ON b.id = bi.booking_id
                   JOIN events e ON e.id = b.event_id
                   JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
                  WHERE et.qr_token = ? OR et.ticket_code = ?
                  LIMIT 1 FOR UPDATE',
                [$input, strtoupper($input)]
            )->getRowArray();

            if (! $t) {
                $db->transRollback();

                return $this->fail('not_found', 'Tiket tidak ditemukan. QR Code tidak dikenali.');
            }

            $info = [
                'ticket_code' => $t['ticket_code'],
                'attendee'    => $t['attendee_name'],
                'category'    => $t['ticket_name'],
                'event'       => $t['event_name'],
                'booking'     => $t['booking_code'],
            ];

            if ((int) $t['event_id'] !== $eventId) {
                $db->transRollback();

                return $this->fail('wrong_event', 'Tiket ini untuk acara lain: "' . $t['event_name'] . '".', $info);
            }
            if ($t['booking_status'] !== 'paid') {
                $db->transRollback();

                return $this->fail('unpaid', 'Pembayaran tiket ini belum terverifikasi.', $info);
            }
            if ($t['ticket_status'] === 'cancelled') {
                $db->transRollback();

                return $this->fail('cancelled', 'Tiket ini sudah dibatalkan.', $info);
            }

            $now = date('Y-m-d H:i:s');

            if ($t['ticket_status'] === 'used') {
                $prev = $db->query(
                    "SELECT checkin_time FROM check_ins WHERE e_ticket_id = ? AND status = 'success' ORDER BY id LIMIT 1",
                    [$t['id']]
                )->getRowArray();
                $db->table('check_ins')->insert(['e_ticket_id' => $t['id'], 'officer_id' => $officerId, 'checkin_time' => $now, 'status' => 'rejected']);
                $db->transCommit();

                return $this->fail(
                    'used',
                    'Tiket SUDAH DIGUNAKAN' . ($prev ? ' pada ' . waktu($prev['checkin_time']) : '') . '.',
                    $info
                );
            }

            // Atomik: hanya satu petugas yang bisa mengubah valid -> used.
            $db->query("UPDATE e_tickets SET status = 'used' WHERE id = ? AND status = 'valid'", [$t['id']]);
            if ($db->affectedRows() !== 1) {
                $db->transRollback();

                return $this->fail('used', 'Tiket baru saja digunakan oleh petugas lain.', $info);
            }

            $db->table('check_ins')->insert(['e_ticket_id' => $t['id'], 'officer_id' => $officerId, 'checkin_time' => $now, 'status' => 'success']);
            $db->transCommit();

            return [
                'ok'      => true,
                'code'    => 'success',
                'message' => 'Check-in berhasil. Silakan masuk.',
                'ticket'  => $info + ['checkin_time' => waktu($now)],
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Check-in gagal: ' . $e->getMessage());

            return $this->fail('error', 'Terjadi kesalahan sistem saat validasi. Coba lagi.');
        }
    }

    private function fail(string $code, string $message, array $ticket = []): array
    {
        return ['ok' => false, 'code' => $code, 'message' => $message] + ($ticket ? ['ticket' => $ticket] : []);
    }
}
