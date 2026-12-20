<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $query = Transaction::withSum('items as items_count', 'qty')
            ->whereBetween('transaction_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        $transactions = $query->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_items' => (int) $transactions->sum('items_count'),
            'total_revenue' => (int) $transactions->sum('total'),
        ];

        return view('reports.index', compact('startDate', 'endDate', 'summary'));
    }

    public function apiData(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $transactions = Transaction::with(['member:id,name', 'user:id,name'])
            ->withSum('items as items_count', 'qty')
            ->whereBetween('transaction_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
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
}
