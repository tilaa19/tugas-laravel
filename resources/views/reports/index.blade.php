@extends('templates.layoutApp')

@push('style')
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
    crossorigin="anonymous"
  />
@endpush

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Sales Report</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Report</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <!-- Filter Card -->
      <div class="card mb-3">
        <div class="card-body">
          <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
              <label for="start_date" class="form-label">Tanggal Mulai</label>
              <input
                type="date"
                class="form-control"
                id="start_date"
                name="start_date"
                value="{{ $startDate }}"
              />
            </div>
            <div class="col-md-4">
              <label for="end_date" class="form-label">Tanggal Selesai</label>
              <input
                type="date"
                class="form-control"
                id="end_date"
                name="end_date"
                value="{{ $endDate }}"
              />
            </div>
            <div class="col-md-4 d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel me-1"></i>
                Filter
              </button>
              <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset
              </a>
            </div>
          </form>
        </div>
      </div>

      <!-- Summary Boxes -->
      <div class="row mb-3">
        <div class="col-lg-4 col-md-6">
          <div class="small-box text-bg-primary">
            <div class="inner">
              <h3>{{ number_format($summary['total_transactions'], 0, ',', '.') }}</h3>
              <p>Total Transaksi</p>
            </div>
            <i class="small-box-icon bi bi-cart-check"></i>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="small-box text-bg-success">
            <div class="inner">
              <h3>{{ number_format($summary['total_items'], 0, ',', '.') }}</h3>
              <p>Total Item Terjual</p>
            </div>
            <i class="small-box-icon bi bi-box-seam"></i>
          </div>
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="small-box text-bg-warning">
            <div class="inner">
              <h3>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</h3>
              <p>Total Omzet</p>
            </div>
            <i class="small-box-icon bi bi-cash-stack"></i>
          </div>
        </div>
      </div>

      <!-- Table Card -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            Laporan Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
          </h3>
        </div>
        <div class="card-body">
          <div class="d-flex gap-2 mb-3">
            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
              Export CSV
            </button>
            <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
              Export JSON
            </button>
            <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-printer me-1" aria-hidden="true"></i>
              Print
            </button>
          </div>
          <div id="report-table" aria-label="Sales Report"></div>
          <div
            id="table-pagination"
            class="d-flex flex-wrap gap-2 justify-content-end mt-2"
          ></div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('script')
  <script
    src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous"
  ></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const apiUrl = "{{ route('reports.api', ['start_date' => $startDate, 'end_date' => $endDate]) }}".replace(/&amp;/g, '&');

      const table = new Tabulator('#report-table', {
        ajaxURL: apiUrl,
        layout: 'fitColumns',
        pagination: 'local',
        paginationElement: document.getElementById('table-pagination'),
        paginationSize: 10,
        paginationSizeSelector: [10, 25, 50, 100],
        columns: [
          { title: 'Invoice', field: 'invoice_code', width: 170 },
          { title: 'Tanggal', field: 'transaction_date', width: 160 },
          { title: 'Member', field: 'member_name' },
          { title: 'Kasir', field: 'cashier_name', width: 130 },
          { title: 'Item', field: 'items_count', width: 80, hozAlign: 'center' },
          {
            title: 'Total',
            field: 'total',
            formatter: 'money',
            formatterParams: { symbol: 'Rp ', thousand: '.', decimal: ',', precision: 0 },
          },
          {
            title: 'Bayar',
            field: 'paid',
            formatter: 'money',
            formatterParams: { symbol: 'Rp ', thousand: '.', decimal: ',', precision: 0 },
          },
          {
            title: 'Kembalian',
            field: 'change',
            formatter: 'money',
            formatterParams: { symbol: 'Rp ', thousand: '.', decimal: ',', precision: 0 },
          },
        ],
      });

      table.on('renderComplete', () => {
        document.querySelectorAll('#table-pagination button').forEach((button) => {
          button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
        });
      });

      document
        .getElementById('export-csv')
        .addEventListener('click', () => table.download('csv', 'sales-report.csv'));
      document
        .getElementById('export-json')
        .addEventListener('click', () => table.download('json', 'sales-report.json'));
      document
        .getElementById('print-table')
        .addEventListener('click', () => table.print(false, true));
    });
  </script>
@endpush
