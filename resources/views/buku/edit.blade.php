@extends('layouts.app')

@section('title', 'Edit Buku - ' . $buku->judul)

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
                    <li class="breadcrumb-item">
                        <a href="{{ route('buku.show', $buku->id) }}" class="text-decoration-none">
                            {{ Str::limit($buku->judul, 30) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <h1 class="h2 mb-0">
                <i class="bi bi-pencil text-primary me-2"></i>Edit Buku
            </h1>
            <p class="text-muted mb-0">Perbarui informasi buku "{{ $buku->judul }}"</p>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body p-3 p-sm-4">
                <form action="{{ route('buku.update', $buku->id) }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <!-- Judul Buku -->
                    <div class="form-floating mb-4">
                        <input type="text" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul', $buku->judul) }}" 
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
                               value="{{ old('penulis', $buku->penulis) }}" 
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
                                       value="{{ old('isbn', $buku->isbn) }}" 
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
                                       value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" 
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
                                  placeholder="Masukkan deskripsi buku (opsional)">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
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
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div>
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-outline-info me-2">
                                <i class="bi bi-eye me-2"></i>Lihat Detail
                            </a>
                            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Koleksi
                            </a>
                        </div>
                        <div>
                            <button type="reset" class="btn btn-outline-warning me-2">
                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>Update Buku
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Current Info Card -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Saat Ini
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-current">
                            <small class="text-muted d-block">ID Buku</small>
                            <strong>#{{ $buku->id }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-current">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-primary">
                                <i class="bi bi-pencil me-1"></i>Sedang Diedit
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.info-current {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #0d6efd;
}
</style>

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

// Confirm before reset
document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
    if (!confirm('Apakah Anda yakin ingin mereset form? Semua perubahan yang belum disimpan akan hilang.')) {
        e.preventDefault();
    }
});
</script>
@endsection