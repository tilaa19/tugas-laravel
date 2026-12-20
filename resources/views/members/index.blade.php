@extends('templates.layoutApp')

@push('style')
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
    crossorigin="anonymous"
  />
@endpush

@section('content')
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Manage Members</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Members</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Terjadi kesalahan input:</strong>
          <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#createMemberModal"
              >
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                MEMBER
              </button>
              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 16rem">
                  <span class="input-group-text">
                    <i class="bi bi-search" aria-hidden="true"></i>
                  </span>
                  <input
                    id="table-filter"
                    type="search"
                    class="form-control"
                    placeholder="Filter rows&hellip;"
                    aria-label="Filter rows"
                  />
                </div>
              </div>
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
              <div id="member-table" aria-label="Members"></div>
              <div
                id="table-pagination"
                class="d-flex flex-wrap gap-2 justify-content-end mt-2"
              ></div>
            </div>
            <div class="card-footer bg-body text-body-secondary small">
              Powered by
              <a href="https://tabulator.info/" target="_blank" rel="noopener">Tabulator</a>
              &mdash; vanilla JS, no jQuery required.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->

  <form id="delete-member-form" method="POST" class="d-none">
    @csrf
    @method('DELETE')
  </form>
@endsection

@section('modal')
  @include('members.modal')
@endsection

@push('script')
  <script
    src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous"
  ></script>
  <script>
    window.deleteMember = function (id) {
      if (!confirm('Yakin ingin menghapus member ini?')) {
        return;
      }

      const form = document.getElementById('delete-member-form');
      form.action = "{{ url('members') }}/" + id;
      form.submit();
    };

    document.addEventListener('DOMContentLoaded', () => {
      const table = new Tabulator('#member-table', {
        ajaxURL: "{{ route('members.api') }}",
        layout: 'fitColumns',
        filterMode: 'local',
        pagination: 'local',
        paginationElement: document.getElementById('table-pagination'),
        paginationSize: 10,
        paginationSizeSelector: [10, 25, 50, 100],
        movableColumns: true,
        columns: [
          { title: 'ID', field: 'id', width: 80, headerSort: true },
          { title: 'Name', field: 'name' },
          { title: 'Phone', field: 'phone', width: 170 },
          { title: 'Email', field: 'email' },
          { title: 'Address', field: 'address' },
          {
            title: 'Aksi',
            field: 'id',
            formatter: function (cell) {
              var id = cell.getValue();
              var editUrl = "{{ url('members') }}/" + id + '/edit';
              return `
                <a href="${editUrl}" class="btn btn-sm btn-success">Edit</a>
                <button type="button" onclick="deleteMember(${id})" class="btn btn-sm btn-danger">Hapus</button>
              `;
            },
            headerSort: false,
            borderless: true,
            width: 170,
            hozAlign: 'center',
          },
        ],
      });

      table.on('tableBuilt', () => {
        const grid = document.getElementById('member-table');
        grid.removeAttribute('aria-owns');
        grid.querySelector('.tabulator-tableholder').setAttribute('role', 'rowgroup');
        grid.querySelector('.tabulator-table').setAttribute('role', 'presentation');
      });

      table.on('renderComplete', () => {
        document.querySelectorAll('#table-pagination button').forEach((button) => {
          button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
        });
      });

      document.getElementById('table-filter').addEventListener('input', (e) => {
        const value = e.target.value;
        if (value) {
          table.setFilter([
            [
              { field: 'name', type: 'like', value: value },
              { field: 'email', type: 'like', value: value },
              { field: 'phone', type: 'like', value: value },
            ],
          ]);
        } else {
          table.clearFilter();
        }
      });

      document
        .getElementById('export-csv')
        .addEventListener('click', () => table.download('csv', 'members.csv'));
      document
        .getElementById('export-json')
        .addEventListener('click', () => table.download('json', 'members.json'));
      document
        .getElementById('print-table')
        .addEventListener('click', () => table.print(false, true));

      @if ($errors->any())
        const createModalEl = document.getElementById('createMemberModal');
        if (createModalEl && window.bootstrap?.Modal) {
          new bootstrap.Modal(createModalEl).show();
        }
      @endif
    });
  </script>
@endpush
