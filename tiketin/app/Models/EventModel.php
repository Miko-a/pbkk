<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organizer_id',
        'category_id',
        'event_name',
        'slug',
        'description',
        'poster',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'address',
        'status',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Acara terbit yang belum lewat, lengkap dengan kategori, harga mulai, dan total sisa tiket.
     * Dipakai halaman beranda dan katalog.
     */
    public function publicListing(): static
    {
        return $this->select(
            "events.*, c.category_name,
             (SELECT MIN(t.price) FROM ticket_categories t WHERE t.event_id = events.id AND t.deleted_at IS NULL AND t.status = 'active') AS min_price,
             (SELECT COALESCE(SUM(GREATEST(t.quota - t.reserved_qty - t.sold_qty, 0)), 0) FROM ticket_categories t WHERE t.event_id = events.id AND t.deleted_at IS NULL AND t.status = 'active') AS available",
            false
        )
            ->join('event_categories c', 'c.id = events.category_id')
            ->where('events.status', 'published')
            ->where('events.event_date >=', date('Y-m-d'));
    }

    /** Slug unik dari nama acara (tambah sufiks angka jika bentrok). */
    public function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $i    = 2;

        while (true) {
            $q = $this->db->table('events')->where('slug', $slug);
            if ($ignoreId) {
                $q->where('id !=', $ignoreId);
            }
            if ($q->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
