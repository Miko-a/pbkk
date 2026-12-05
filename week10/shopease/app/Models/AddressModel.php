<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table         = 'addresses';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'label', 'recipient_name', 'phone', 'address', 'city', 'postal_code', 'is_default'];

    public function forUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function findOwned(int $id, int $userId): ?array
    {
        return $this->where('id', $id)->where('user_id', $userId)->first();
    }

    /** Jadikan satu alamat sebagai alamat utama; alamat lain milik user ini menjadi bukan utama. */
    public function makeDefault(int $id, int $userId): void
    {
        $this->builder()->where('user_id', $userId)->update(['is_default' => 0]);
        $this->update($id, ['is_default' => 1]);
    }

    /** Teks alamat lengkap untuk disalin ke pesanan. */
    public static function fullText(array $a): string
    {
        return trim($a['address']) . ', ' . trim($a['city']) . ' ' . trim($a['postal_code']);
    }
}
