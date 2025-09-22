@extends('layouts.app')

@section('title', 'Tambah Buku Baru')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('buku.index') }}" class="text-decoration-none">
                            <i class="bi bi-house me-1"></i>Koleksi Buku
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Tambah Buku Baru</li>
                </ol>
            </nav>
            <h1 class="h2 mb-0">
                <i class="bi bi-plus-circle text-primary me-2"></i>Tambah Buku Baru
            </h1>
            <p class="text-muted mb-0">Lengkapi informasi untuk menambahkan buku ke koleksi</p>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body p-3 p-sm-4">
                <form action="{{ route('buku.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    
                    <!-- Judul Buku -->
                    <div class="form-floating mb-4">
                        <input type="text" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul') }}" 
                               placeholder="Masukkan judul buku"
                               required>
                        <label for="judul">
                            <i class="bi bi-book me-2"></i>Judul Buku <span class="text-danger">*</span>
                        </label>
                        @error('judul')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Penulis -->
                    <div class="form-floating mb-4">
                        <input type="text" 
                               class="form-control @error('penulis') is-invalid @enderror" 
                               id="penulis" 
                               name="penulis" 
                               value="{{ old('penulis') }}" 
                               placeholder="Masukkan nama penulis"
                               required>
                        <label for="penulis">
                            <i class="bi bi-person me-2"></i>Penulis <span class="text-danger">*</span>
                        </label>
                        @error('penulis')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="row g-2 g-sm-3 mb-4">
                        <!-- ISBN -->
                        <div class="col-12 col-sm-6">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('isbn') is-invalid @enderror" 
                                       id="isbn" 
                                       name="isbn" 
                                       value="{{ old('isbn') }}" 
                                       placeholder="978-xxx-xxx-xxx-x"
                                       required>
                                <label for="isbn">
                                    <i class="bi bi-upc me-2"></i>ISBN <span class="text-danger">*</span>
                                </label>
                                @error('isbn')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Tahun Terbit -->
                        <div class="col-12 col-sm-6">
                            <div class="form-floating">
                                <input type="number" 
                                       class="form-control @error('tahun_terbit') is-invalid @enderror" 
                                       id="tahun_terbit" 
                                       name="tahun_terbit" 
                                       value="{{ old('tahun_terbit') }}" 
                                       min="1000" 
                                       max="{{ date('Y') }}" 
                                       placeholder="{{ date('Y') }}"
                                       required>
                                <label for="tahun_terbit">
                                    <i class="bi bi-calendar-event me-2"></i>Tahun Terbit <span class="text-danger">*</span>
                                </label>
                                @error('tahun_terbit')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-floating mb-4">
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4" 
                                  style="height: 120px;"
                                  placeholder="Masukkan deskripsi buku (opsional)">{{ old('deskripsi') }}</textarea>
                        <label for="deskripsi">
                            <i class="bi bi-file-text me-2"></i>Deskripsi
                        </label>
                        @error('deskripsi')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center pt-3 border-top gap-2 gap-sm-0">
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-lg order-2 order-sm-1">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <div class="d-flex flex-column flex-sm-row gap-2 order-1 order-sm-2">
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>Simpan Buku
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Help Card -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-lightbulb me-2"></i>Tips Pengisian
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-check-circle text-success me-2 mt-1"></i>
                            <div>
                                <strong>Judul yang Jelas</strong>
                                <small class="d-block text-muted">Gunakan judul lengkap dan resmi dari buku</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-check-circle text-success me-2 mt-1"></i>
                            <div>
                                <strong>ISBN yang Valid</strong>
                                <small class="d-block text-muted">Format: 978-xxx-xxx-xxx-x (13 digit)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Auto-format ISBN
document.getElementById('isbn').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 3) {
        value = value.substring(0, 3) + '-' + value.substring(3);
    }
    if (value.length >= 7) {
        value = value.substring(0, 7) + '-' + value.substring(7);
    }
    if (value.length >= 11) {
        value = value.substring(0, 11) + '-' + value.substring(11);
    }
    if (value.length >= 15) {
        value = value.substring(0, 15) + '-' + value.substring(15);
    }
    e.target.value = value;
});
</script>
@endsection