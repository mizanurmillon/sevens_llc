<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Blog;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index() {
        $total_user = User::whereNot('status', 'admin')->count();
        $total_blog = Blog::count();
        $total_order = Order::count();
        $total_product = Product::count();
        return view('backend.layouts.index', compact('total_user', 'total_blog','total_order','total_product'));
    }
}
