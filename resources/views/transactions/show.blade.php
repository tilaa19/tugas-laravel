@extends('templates.layoutApp')

@push('style')
  <style>
    @media print {
      .app-header,
      .app-sidebar,
      .app-footer,
      .app-content-header,
      .no-print {
        display: none !important;
      }
      .app-main {
        margin-left: 0 !important;
      }
      .card {
        border: none !important;
        box-shadow: none !important;
      }
    }
  </style>
@endpush

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Detail Transaksi</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transactions</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{ $transaction->invoice_code }}</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <div>
                <h3 class="card-title mb-0 fw-bold">{{ $transaction->invoice_code }}</h3>
                <div class="text-body-secondary small">
                  {{ $transaction->transaction_date?->format('d/m/Y H:i') }}
                </div>
              </div>
              <div class="no-print d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-printer me-1"></i>
                  Cetak Struk
                </button>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-secondary">
                  <i class="bi bi-arrow-left me-1"></i>
                  Kembali
                </a>
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-4">
                <div class="col-sm-6">
                  <div class="text-body-secondary small">Pelanggan / Member</div>
                  <div class="fw-semibold">{{ $transaction->member?->name ?? 'Pelanggan Umum' }}</div>
                  @if ($transaction->member?->phone)
                    <div class="small text-body-secondary">{{ $transaction->member->phone }}</div>
                  @endif
                </div>
                <div class="col-sm-6 text-sm-end">
                  <div class="text-body-secondary small">Kasir</div>
                  <div class="fw-semibold">{{ $transaction->user?->name ?? '-' }}</div>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>Produk</th>
                      <th class="text-end">Harga</th>
                      <th class="text-center">Qty</th>
                      <th class="text-end">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($transaction->items as $i => $item)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->product?->name ?? '(Produk dihapus)' }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <th colspan="4" class="text-end">Total</th>
                      <th class="text-end fs-6">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                      <td colspan="4" class="text-end">Bayar</td>
                      <td class="text-end">Rp {{ number_format($transaction->paid, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                      <td colspan="4" class="text-end">Kembalian</td>
                      <td class="text-end text-success fw-semibold">
                        Rp {{ number_format($transaction->change, 0, ',', '.') }}
                      </td>
                    </tr>
                  </tfoot>
                </table>
              </div>

              @if ($transaction->notes)
                <div class="mt-3">
                  <div class="text-body-secondary small">Catatan:</div>
                  <div>{{ $transaction->notes }}</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
