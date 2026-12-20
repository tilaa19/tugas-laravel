@extends('templates.layoutApp')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Edit Category</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit Category</li>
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
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Form Edit Category</h3>
            </div>
            <form method="POST" action="{{ route('categories.update', $category) }}">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="mb-3 row">
                  <label for="name" class="col-sm-3 col-form-label">Category Name</label>
                  <div class="col-sm-9">
                    <input
                      type="text"
                      class="form-control @error('name') is-invalid @enderror"
                      id="name"
                      name="name"
                      value="{{ old('name', $category->name) }}"
                      required
                    />
                    @error('name')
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
                      rows="3"
                    >{{ old('description', $category->description) }}</textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                  <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                  Back
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1" aria-hidden="true"></i>
                  Update Category
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
