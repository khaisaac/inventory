<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display reports index page.
     */
    public function index()
    {
        // Summary stats
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $lowStockCount = Product::where('stock', '<=', 10)->count();
        $outOfStockCount = Product::where('stock', 0)->count();

        $todayIn = Transaction::incoming()->today()->sum('quantity');
        $todayOut = Transaction::outgoing()->today()->sum('quantity');

        $monthIn = Transaction::incoming()
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('quantity');
        $monthOut = Transaction::outgoing()
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('quantity');

        return view('reports.index', compact(
            'totalProducts', 'totalStock', 'lowStockCount', 'outOfStockCount',
            'todayIn', 'todayOut', 'monthIn', 'monthOut'
        ));
    }

    /**
     * Display stock report.
     */
    public function stock(Request $request)
    {
        $query = Product::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'out':
                    $query->where('stock', 0);
                    break;
                case 'low':
                    $query->where('stock', '>', 0)->where('stock', '<=', 10);
                    break;
                case 'normal':
                    $query->where('stock', '>', 10);
                    break;
            }
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sortBy = $request->get('sort', 'name');
        $sortDir = $request->get('dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $products = $query->paginate(25);
        $categories = Product::distinct()->pluck('category')->filter();

        // Summary
        $summary = [
            'total_products' => Product::count(),
            'total_stock' => Product::sum('stock'),
            'total_value' => Product::selectRaw('SUM(stock * price) as value')->value('value') ?? 0,
            'out_of_stock' => Product::where('stock', 0)->count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<=', 10)->count(),
        ];

        return view('reports.stock', compact('products', 'categories', 'summary'));
    }

    /**
     * Display transactions report.
     */
    public function transactions(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $query = Transaction::with(['product', 'user'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->latest('transaction_date')->latest('id')->get();

        // Summary
        $summary = [
            'total_transactions' => $transactions->count(),
            'total_in' => $transactions->where('type', 'in')->sum('quantity'),
            'total_out' => $transactions->where('type', 'out')->sum('quantity'),
            'count_in' => $transactions->where('type', 'in')->count(),
            'count_out' => $transactions->where('type', 'out')->count(),
        ];

        // Daily summary for chart
        $dailyData = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('DATE(transaction_date) as date, type, SUM(quantity) as total')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        $chartLabels = [];
        $chartIn = [];
        $chartOut = [];

        $period = Carbon::parse($startDate)->daysUntil($endDate);
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d/m');
            $chartIn[] = $dailyData->where('date', $dateStr)->where('type', 'in')->first()->total ?? 0;
            $chartOut[] = $dailyData->where('date', $dateStr)->where('type', 'out')->first()->total ?? 0;
        }

        // Top products
        $topIncoming = Transaction::with('product')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where('type', 'in')
            ->selectRaw('product_id, SUM(quantity) as total')
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topOutgoing = Transaction::with('product')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where('type', 'out')
            ->selectRaw('product_id, SUM(quantity) as total')
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('reports.transactions', compact(
            'transactions', 'summary', 'startDate', 'endDate',
            'chartLabels', 'chartIn', 'chartOut',
            'topIncoming', 'topOutgoing'
        ));
    }
}
