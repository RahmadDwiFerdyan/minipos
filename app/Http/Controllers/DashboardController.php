<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// class DashboardController extends Controller
// {

//     public function index()
//     {
//         $totalCategories = Category::count();
//         $totalProducts = Product::count();
//         $totalCustomers = Customer::count();
//         $totalTransactions = Transaction::count();
//         $totalRevenue = Transaction::sum('total_price');
//         return view('dashboard', compact(
//             'totalCategories',
//             'totalProducts',
//             'totalCustomers',
//             'totalTransactions',
//             'totalRevenue'
//         ));
//     }
// }


class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total_price');

        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        $todayRevenue = Transaction::whereDate('created_at', today())->sum('total_price');

        $dailySales = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->limit(7)
            ->get();

        $productSales = Transaction::join('products', 'transactions.product_id', '=', 'products.id')
            ->select(
                'products.name as product_name',
                DB::raw('SUM(transactions.qty) as total_sold')
            )
            ->groupBy('products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $topProduct = $productSales->first();

        $topCustomer = Transaction::join('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select(
                'customers.name as customer_name',
                DB::raw('COUNT(transactions.id) as total_transaction')
            )
            ->groupBy('customers.name')
            ->orderByDesc('total_transaction')
            ->first();

        $latestTransactions = Transaction::with(['customer', 'product'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalCustomers',
            'totalTransactions',
            'totalRevenue',
            'todayTransactions',
            'todayRevenue',
            'dailySales',
            'productSales',
            'topProduct',
            'topCustomer',
            'latestTransactions'
        ));
    }
}
