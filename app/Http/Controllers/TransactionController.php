<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['product', 'user']);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('transaction_date', $request->date);
        }

        // Search by product name or barcode
        if ($request->filled('search')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        $transactions = $query->latest('transaction_date')
            ->latest('id')
            ->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(string $id)
    {
        $transaction = Transaction::with(['product', 'user'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show incoming transaction form.
     */
    public function incoming()
    {
        $todayTransactions = Transaction::with('product')
            ->incoming()
            ->today()
            ->latest()
            ->get();

        return view('transactions.incoming', compact('todayTransactions'));
    }

    /**
     * Store incoming transaction.
     */
    public function storeIncoming(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $request->quantity;

            // Update product stock
            $product->update(['stock' => $stockAfter]);

            // Create transaction record
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'in',
                'quantity' => $request->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'transaction_date' => $request->date ?? today(),
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('transactions.incoming')
                ->with('success', "Barang masuk berhasil! {$product->name} +{$request->quantity} {$product->unit}. Stok: {$stockBefore} → {$stockAfter}");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show outgoing transaction form.
     */
    public function outgoing()
    {
        $todayTransactions = Transaction::with('product')
            ->outgoing()
            ->today()
            ->latest()
            ->get();

        return view('transactions.outgoing', compact('todayTransactions'));
    }

    /**
     * Store outgoing transaction.
     */
    public function storeOutgoing(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $stockBefore = $product->stock;

            // Check if enough stock
            if ($stockBefore < $request->quantity) {
                return redirect()->back()
                    ->with('error', "Stok tidak cukup! Stok tersedia: {$stockBefore} {$product->unit}")
                    ->withInput();
            }

            $stockAfter = $stockBefore - $request->quantity;

            // Update product stock
            $product->update(['stock' => $stockAfter]);

            // Create transaction record
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'out',
                'quantity' => $request->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'transaction_date' => $request->date ?? today(),
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('transactions.outgoing')
                ->with('success', "Barang keluar berhasil! {$product->name} -{$request->quantity} {$product->unit}. Stok: {$stockBefore} → {$stockAfter}");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())
                ->withInput();
        }
    }
}
