<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $products   = new ProductModel();
        $categories = (new CategoryModel())->withActiveProductCount();

        return view('frontend/home', [
            'title'       => 'Belanja Mudah, Harga Ramah',
            'categories'  => $categories,
            'latest'      => $products->latest(8),
            'bestSellers' => (new ProductModel())->bestSellers(4),
            'showcase'    => (new ProductModel())->showcaseByCategory(array_column($categories, 'slug')),
        ]);
    }
}
