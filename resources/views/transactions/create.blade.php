@extends('templates.layoutApp')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Transaksi Baru</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transactions</a></li>
              <li class="breadcrumb-item active" aria-current="page">Transaksi Baru</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Terjadi kesalahan:</strong>
          <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
        @csrf
        <div class="row">
          <div class="col-lg-8">
            <div class="card mb-3">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Daftar Produk</h3>
                <button type="button" class="btn btn-sm btn-primary" id="add-item-btn">
                  <i class="bi bi-plus-circle me-1"></i>
                  Tambah Item
                </button>
              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover align-middle mb-0" id="items-table">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 45%">Produk</th>
                      <th style="width: 15%">Harga</th>
                      <th style="width: 14%">Qty</th>
                      <th style="width: 18%">Subtotal</th>
                      <th style="width: 8%" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="items-body"></tbody>
                </table>
              </div>
              <div class="card-footer text-body-secondary small">
                @if ($products->isEmpty())
                  <span class="text-danger">Tidak ada produk dengan stok tersedia.</span>
                @else
                  Pilih produk dan atur jumlah pembelian. Stok akan berkurang otomatis setelah transaksi disimpan.
                @endif
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Ringkasan Pembayaran</h3>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label for="transaction_date" class="form-label">Tanggal Transaksi</label>
                  <input
                    type="datetime-local"
                    class="form-control"
                    id="transaction_date"
                    name="transaction_date"
                    value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                  />
                </div>

                <div class="mb-3">
                  <label for="member_id" class="form-label">Member (Opsional)</label>
                  <select class="form-select" id="member_id" name="member_id">
                    <option value="">-- Pelanggan Umum --</option>
                    @foreach ($members as $member)
                      <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->name }} ({{ $member->phone }})
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="mb-3">
                  <label for="notes" class="form-label">Catatan (Opsional)</label>
                  <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                </div>

                <hr />

                <div class="d-flex justify-content-between mb-2">
                  <span class="fw-semibold">Total Belanja</span>
                  <span class="fs-5 fw-bold text-primary" id="total-display">Rp 0</span>
                </div>

                <div class="mb-3">
                  <label for="paid" class="form-label">Bayar (Rp)</label>
                  <input
                    type="number"
                    class="form-control form-control-lg @error('paid') is-invalid @enderror"
                    id="paid"
                    name="paid"
                    min="0"
                    value="{{ old('paid', 0) }}"
                    required
                  />
                  @error('paid')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="d-flex justify-content-between mb-2">
                  <span class="fw-semibold">Kembalian</span>
                  <span class="fs-5 fw-bold text-success" id="change-display">Rp 0</span>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                  <i class="bi bi-arrow-left me-1"></i>
                  Back
                </a>
                <button
                  type="submit"
                  class="btn btn-primary"
                  id="submit-btn"
                  @disabled($products->isEmpty())
                >
                  <i class="bi bi-check-circle me-1"></i>
                  Simpan Transaksi
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('script')
  <script>
    const PRODUCTS = @json($products);

    function formatRupiah(amount) {
      return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
    }

    let rowIndex = 0;

    function buildProductOptions(selectedId = '') {
      let html = '<option value="">-- Pilih Produk --</option>';
      PRODUCTS.forEach((p) => {
        const selected = String(p.id) === String(selectedId) ? 'selected' : '';
        html += `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}" ${selected}>${p.name} (Stok: ${p.stock})</option>`;
      });
      return html;
    }

    function addItemRow(selectedId = '', qty = 1) {
      const idx = rowIndex++;
      const tbody = document.getElementById('items-body');
      const tr = document.createElement('tr');
      tr.dataset.index = idx;
      tr.innerHTML = `
        <td>
          <select name="items[${idx}][product_id]" class="form-select form-select-sm product-select" required>
            ${buildProductOptions(selectedId)}
          </select>
        </td>
        <td class="price-cell text-end">Rp 0</td>
        <td>
          <input type="number" name="items[${idx}][qty]" class="form-control form-control-sm qty-input" min="1" value="${qty}" required />
        </td>
        <td class="subtotal-cell text-end fw-semibold">Rp 0</td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Hapus item">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      `;
      tbody.appendChild(tr);

      tr.querySelector('.product-select').addEventListener('change', recalc);
      tr.querySelector('.qty-input').addEventListener('input', recalc);
      tr.querySelector('.remove-row-btn').addEventListener('click', () => {
        if (document.querySelectorAll('#items-body tr').length > 1) {
          tr.remove();
          recalc();
        }
      });

      recalc();
    }

    function recalc() {
      let total = 0;

      document.querySelectorAll('#items-body tr').forEach((tr) => {
        const select = tr.querySelector('.product-select');
        const qtyInput = tr.querySelector('.qty-input');
        const opt = select.options[select.selectedIndex];
        const price = opt ? Number(opt.dataset.price || 0) : 0;
        const stock = opt && opt.dataset.stock ? Number(opt.dataset.stock) : 0;

        if (stock > 0) {
          qtyInput.max = stock;
        } else {
          qtyInput.removeAttribute('max');
        }

        const qty = Math.max(1, Number(qtyInput.value || 1));
        const subtotal = price * qty;
        total += subtotal;

        tr.querySelector('.price-cell').textContent = formatRupiah(price);
        tr.querySelector('.subtotal-cell').textContent = formatRupiah(subtotal);
      });

      const paid = Number(document.getElementById('paid').value || 0);
      const change = paid - total;

      document.getElementById('total-display').textContent = formatRupiah(total);
      const changeEl = document.getElementById('change-display');
      changeEl.textContent = formatRupiah(change);
      changeEl.classList.toggle('text-danger', change < 0);
      changeEl.classList.toggle('text-success', change >= 0);
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('add-item-btn').addEventListener('click', () => addItemRow());
      document.getElementById('paid').addEventListener('input', recalc);

      addItemRow();
    });
  </script>
@endpush
