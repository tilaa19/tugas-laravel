@extends('templates.layoutApp')

@section('content')
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Edit Product</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
            </ol>
          </nav>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Terjadi kesalahan input:</strong>
          <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Close"
          ></button>
        </div>
      @endif

      <!--begin::Row-->
      <div class="row">
        <div class="col-lg-8">
          <!--begin::Card-->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Form Edit Product</h3>
            </div>
            <form
              method="POST"
              action="{{ route('products.update', $product) }}"
              enctype="multipart/form-data"
            >
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="mb-3 row">
                  <label for="name" class="col-sm-3 col-form-label">Product Name</label>
                  <div class="col-sm-9">
                    <input
                      type="text"
                      class="form-control @error('name') is-invalid @enderror"
                      id="name"
                      name="name"
                      value="{{ old('name', $product->name) }}"
                      required
                    />
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="mb-3 row">
                  <label for="price" class="col-sm-3 col-form-label">Price</label>
                  <div class="col-sm-9">
                    <input
                      type="number"
                      class="form-control @error('price') is-invalid @enderror"
                      id="price"
                      name="price"
                      value="{{ old('price', $product->price) }}"
                      min="0"
                      required
                    />
                    @error('price')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="mb-3 row">
                  <label for="stock" class="col-sm-3 col-form-label">Stock</label>
                  <div class="col-sm-9">
                    <input
                      type="number"
                      class="form-control @error('stock') is-invalid @enderror"
                      id="stock"
                      name="stock"
                      value="{{ old('stock', $product->stock) }}"
                      min="0"
                      required
                    />
                    @error('stock')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="mb-3 row">
                  <label for="description" class="col-sm-3 col-form-label">Description</label>
                  <div class="col-sm-9">
                    <textarea
                      class="form-control @error('description') is-invalid @enderror"
                      id="description"
                      name="description"
                      rows="4"
                      required
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="mb-3 row">
                  <label for="image" class="col-sm-3 col-form-label">Image</label>
                  <div class="col-sm-9">
                    @if ($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                      <div class="mb-2">
                        <img
                          src="{{ asset('storage/' . $product->image) }}"
                          alt="{{ $product->name }}"
                          class="img-thumbnail"
                          style="max-height: 160px"
                        />
                      </div>
                    @elseif ($product->image)
                      <div class="mb-2 text-body-secondary small">
                        Gambar saat ini: <code>{{ $product->image }}</code>
                      </div>
                    @endif
                    <input
                      type="file"
                      class="form-control @error('image') is-invalid @enderror"
                      id="image"
                      name="image"
                      accept="image/jpeg,image/jpg,image/png,image/webp"
                    />
                    <div class="form-text">
                      Kosongkan jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG, WEBP. Maks 2 MB.
                    </div>
                    @error('image')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                  <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                  Back
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1" aria-hidden="true"></i>
                  Update Product
                </button>
              </div>
            </form>
          </div>
          <!--end::Card-->
        </div>
        <!-- /.col -->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
@endsection
