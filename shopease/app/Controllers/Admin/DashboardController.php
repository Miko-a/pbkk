<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $orders = new OrderModel();

        return view('admin/dashboard', [
            'title'          => 'Dashboard',
            'productCount'   => (new ProductModel())->countAllResults(),
            'customerCount'  => (new UserModel())->where('role', 'customer')->countAllResults(),
            'orderCount'     => $orders->countAllResults(),
            'paidCount'      => (new PaymentModel())->where('status', 'verified')->countAllResults(),
            'totalSales'     => $orders->totalSales(),
            'byStatus'       => $orders->countByStatus(),
            'sales'          => $orders->salesPerDay(30),
            'waitingPayment' => (new PaymentModel())->where('status', 'waiting')->countAllResults(),
            'recentOrders'   => (new OrderModel())->withCustomer()->orderBy('orders.created_at', 'DESC')->findAll(6),
            'lowStock'       => (new ProductModel())->lowStock(5, 6),
        ]);
    }
}
