<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions.index');
    }

    public function apiData()
    {
        $transactions = Transaction::with(['member:id,name', 'user:id,name'])
            ->withSum('items as items_count', 'qty')
            ->latest('transaction_date')
            ->latest('id')
            ->get()
            ->map(fn (Transaction $t) => [
                'id' => $t->id,
                'invoice_code' => $t->invoice_code,
                'transaction_date' => $t->transaction_date?->format('Y-m-d H:i'),
                'member_name' => $t->member?->name ?? 'Umum',
                'cashier_name' => $t->user?->name ?? '-',
                'items_count' => (int) ($t->items_count ?? 0),
                'total' => $t->total,
                'paid' => $t->paid,
                'change' => $t->change,
            ]);

        return response()->json($transactions);
    }

    public function create()
    {
        $members = Member::orderBy('name')->get(['id', 'name', 'phone']);
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'stock']);

        return view('transactions.create', compact('members', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'transaction_date' => 'nullable|date',
            'paid' => 'required|integer|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Gabungkan qty jika produk yang sama dipilih lebih dari sekali
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $groupedItems[$productId] = ($groupedItems[$productId] ?? 0) + (int) $item['qty'];
        }

        $transaction = DB::transaction(function () use ($validated, $groupedItems) {
            $products = Product::whereIn('id', array_keys($groupedItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $lines = [];

            foreach ($groupedItems as $productId => $qty) {
                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk yang dipilih tidak ditemukan.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $lines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $paid = (int) $validated['paid'];
            if ($paid < $total) {
                throw ValidationException::withMessages([
                    'paid' => 'Nominal bayar kurang dari total belanja (Rp ' . number_format($total, 0, ',', '.') . ').',
                ]);
            }

            $date = isset($validated['transaction_date'])
                ? \Carbon\Carbon::parse($validated['transaction_date'])
                : now();

            $prefix = 'INV-' . $date->format('Ymd') . '-';
            $last = Transaction::where('invoice_code', 'like', $prefix . '%')
                ->orderByDesc('invoice_code')
                ->value('invoice_code');
            $nextNumber = $last ? ((int) substr($last, -4)) + 1 : 1;
            $invoiceCode = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'invoice_code' => $invoiceCode,
                'member_id' => $validated['member_id'] ?? null,
                'user_id' => Auth::id(),
                'total' => $total,
                'paid' => $paid,
                'change' => $paid - $total,
                'notes' => $validated['notes'] ?? null,
                'transaction_date' => $date,
            ]);

            foreach ($lines as $line) {
                $transaction->items()->create([
                    'product_id' => $line['product']->id,
                    'qty' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('stock', $line['qty']);
            }

            return $transaction;
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi ' . $transaction->invoice_code . ' berhasil disimpan.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['member', 'user', 'items.product']);

        return view('transactions.show', compact('transaction'));
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $transaction->load('items');

            foreach ($transaction->items as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->qty);
            }

            $transaction->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Transaksi berhasil dihapus dan stok dikembalikan.',
            ]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok produk telah dikembalikan.');
    }
}
