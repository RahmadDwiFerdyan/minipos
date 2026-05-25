<?php

namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;

use Illuminate\Http\Request;

class ReportController extends Controller
{
     public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'product'])->latest();

        // FILTER HARI
        if ($request->filled('filter_date')) {
            $query->whereDate('created_at', $request->filter_date);
        }

        // FILTER BULAN
        if ($request->filled('filter_month')) {
            $query->whereMonth('created_at', date('m', strtotime($request->filter_month)));
            $query->whereYear('created_at', date('Y', strtotime($request->filter_month)));
        }

        // FILTER CUSTOMER
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // FILTER PRODUK
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $transactions = $query->get();

        $totalRevenue = $transactions->sum('total_price');

        $customers = Customer::all();
        $products = Product::all();

        return view('reports.index', compact(
            'transactions',
            'totalRevenue',
            'customers',
            'products'
        ));
    }
}
