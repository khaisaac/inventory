<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Prepare dashboard data based on role
        $data = [
            'user' => $user,
        ];

        // Add role-specific data
        switch ($user->role) {
            case 'admin':
                // Admin sees everything
                $data['showAllStats'] = true;
                $data['totalUsers'] = User::count();
                $data['totalProducts'] = Product::count();
                $data['totalStock'] = Product::sum('stock');
                $data['totalTransactions'] = Transaction::count();
                $data['lowStockProducts'] = Product::where('stock', '>', 0)->where('stock', '<=', 10)->count();
                $data['outOfStockProducts'] = Product::where('stock', 0)->count();

                // Today's transactions
                $data['todayIncoming'] = Transaction::incoming()->today()->sum('quantity');
                $data['todayOutgoing'] = Transaction::outgoing()->today()->sum('quantity');
                $data['todayIncomingCount'] = Transaction::incoming()->today()->count();
                $data['todayOutgoingCount'] = Transaction::outgoing()->today()->count();

                // Recent transactions
                $data['recentTransactions'] = Transaction::with(['product', 'user'])
                    ->latest()
                    ->limit(10)
                    ->get();

                // Low stock alert
                $data['lowStockItems'] = Product::where('stock', '<=', 10)
                    ->orderBy('stock')
                    ->limit(5)
                    ->get();
                break;

            case 'gudang':
                // Gudang sees product and transaction stats
                $data['showProductStats'] = true;
                $data['showTransactionStats'] = true;
                $data['totalProducts'] = Product::count();
                $data['totalStock'] = Product::sum('stock');
                $data['lowStockProducts'] = Product::where('stock', '>', 0)->where('stock', '<=', 10)->count();
                $data['outOfStockProducts'] = Product::where('stock', 0)->count();

                $data['todayIncoming'] = Transaction::incoming()->today()->sum('quantity');
                $data['todayOutgoing'] = Transaction::outgoing()->today()->sum('quantity');
                $data['todayIncomingCount'] = Transaction::incoming()->today()->count();
                $data['todayOutgoingCount'] = Transaction::outgoing()->today()->count();

                // Recent transactions
                $data['recentTransactions'] = Transaction::with(['product', 'user'])
                    ->latest()
                    ->limit(10)
                    ->get();

                // Low stock alert
                $data['lowStockItems'] = Product::where('stock', '<=', 10)
                    ->orderBy('stock')
                    ->limit(5)
                    ->get();
                break;

            case 'pemilik':
                // Pemilik sees simple overview
                $data['showOverview'] = true;
                $data['totalProducts'] = Product::count();
                $data['totalStock'] = Product::sum('stock');
                $data['lowStockProducts'] = Product::where('stock', '>', 0)->where('stock', '<=', 10)->count();
                $data['outOfStockProducts'] = Product::where('stock', 0)->count();

                // This month stats
                $data['monthIncoming'] = Transaction::incoming()
                    ->whereMonth('transaction_date', now()->month)
                    ->whereYear('transaction_date', now()->year)
                    ->sum('quantity');
                $data['monthOutgoing'] = Transaction::outgoing()
                    ->whereMonth('transaction_date', now()->month)
                    ->whereYear('transaction_date', now()->year)
                    ->sum('quantity');

                // Total inventory value
                $data['totalValue'] = Product::selectRaw('SUM(stock * price) as value')->value('value') ?? 0;
                break;
        }

        return view('dashboard', $data);
    }
}
