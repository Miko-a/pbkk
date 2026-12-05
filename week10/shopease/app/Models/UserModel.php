<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'email', 'phone', 'password', 'role', 'is_active'];

    public const ROLES = [
        'admin'    => ['Administrator', 'danger'],
        'operator' => ['Operator Toko', 'warning'],
        'customer' => ['Customer', 'primary'],
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    /** Daftar customer beserta jumlah pesanan dan total belanja (pesanan yang sudah dibayar). */
    public function customersWithStats(?string $keyword = null): self
    {
        $paid = "'" . implode("','", OrderModel::PAID_STATUSES) . "'";

        $this->select('users.*')
            ->select('COUNT(orders.id) AS order_count', false)
            ->select("COALESCE(SUM(CASE WHEN orders.status IN ({$paid}) THEN orders.total ELSE 0 END), 0) AS total_spent", false)
            ->join('orders', 'orders.user_id = users.id', 'left')
            ->where('users.role', 'customer')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC');

        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()->like('users.name', $keyword)->orLike('users.email', $keyword)->orLike('users.phone', $keyword)->groupEnd();
        }

        return $this;
    }
}
