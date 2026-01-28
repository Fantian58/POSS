<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Core Statistics
        $stats = [
            'total_products' => Product::count(),
            'total_stock' => Product::sum('stock'),
            'today_transactions' => Transaction::whereDate('transaction_date', today())->count(),
            'today_revenue' => Transaction::whereDate('transaction_date', today())->sum('total_price'),
        ];

        // Low Stock Products (stock < 10)
        $low_stock_products = Product::where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->limit(10)
            ->get(['id', 'name', 'stock', 'barcode']);

        // Recent transactions (only for admin)
        $recent_transactions = null;
        if ($user->isAdmin()) {
            $recent_transactions = Transaction::with('user')
                ->orderBy('transaction_date', 'desc')
                ->limit(5)
                ->get(['id', 'transaction_code', 'user_id', 'total_price', 'transaction_date']);
        }

        // Quick access data based on role
        $quick_data = [];
        if ($user->isAdmin()) {
            $quick_data['pending_stock_count'] = $low_stock_products->count();
            $quick_data['monthly_revenue'] = Transaction::whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year)
                ->sum('total_price');
        }

        return view('dashboard', compact(
            'stats', 
            'low_stock_products', 
            'recent_transactions', 
            'quick_data'
        ));
    }
}
