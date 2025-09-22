@extends('layouts.app')

@section('title', $buku->judul . ' - Detail Buku')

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
                    <li class="breadcrumb-item active">Detail Buku</li>
                </ol>
            </nav>
            <h1 class="h2 mb-0">
                <i class="bi bi-book-fill text-primary me-2"></i>{{ $buku->judul }}
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group">
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>Edit Buku
                </a>
                <button type="button" class="btn btn-danger" 
                        onclick="confirmDelete({{ $buku->id }}, '{{ $buku->judul }}')">
                    <i class="bi bi-trash me-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Book Cover Area -->
                    <div class="col-md-4 text-center">
                        <div class="book-cover-placeholder p-4 rounded-3" 
                             style="background: linear-gradient(145deg, #667eea, #764ba2); color: white; min-height: 300px; display: flex; align-items: center; justify-content: center;">
                            <div>
                                <i class="bi bi-book-fill display-1 mb-3"></i>
                                <h5 class="mb-0">{{ $buku->judul }}</h5>
                                <small class="opacity-75">{{ $buku->penulis }}</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Book Details -->
                    <div class="col-md-8">
                        <div class="book-details">
                            <div class="detail-group mb-4">
                                <label class="detail-label">Judul Buku</label>
                                <h4 class="detail-value text-primary">{{ $buku->judul }}</h4>
                            </div>
                            
                            <div class="detail-group mb-4">
                                <label class="detail-label">Penulis</label>
                                <h5 class="detail-value">
                                    <i class="bi bi-person-fill text-muted me-2"></i>{{ $buku->penulis }}
                                </h5>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="detail-group">
                                        <label class="detail-label">ISBN</label>
                                        <p class="detail-value">
                                            <i class="bi bi-upc text-muted me-2"></i>{{ $buku->isbn }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-group">
                                        <label class="detail-label">Tahun Terbit</label>
                                        <p class="detail-value">
                                            <i class="bi bi-calendar-event text-muted me-2"></i>{{ $buku->tahun_terbit }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            @if($buku->deskripsi)
                                <div class="detail-group">
                                    <label class="detail-label">Deskripsi</label>
                                    <div class="detail-value">
                                        <p class="text-muted lh-lg">{{ $buku->deskripsi }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="bi bi-lightning-fill me-2"></i>Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit Buku
                    </a>
                    <button type="button" class="btn btn-danger" 
                            onclick="confirmDelete({{ $buku->id }}, '{{ $buku->judul }}')">
                        <i class="bi bi-trash me-2"></i>Hapus Buku
                    </button>
                    <hr>
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Koleksi
                    </a>
                    <a href="{{ route('buku.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Book Info -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Buku
                </h6>
            </div>
            <div class="card-body">
                <div class="info-item mb-3">
                    <small class="text-muted d-block">ID Buku</small>
                    <strong>#{{ $buku->id }}</strong>
                </div>
                <div class="info-item mb-3">
                    <small class="text-muted d-block">Kategori</small>
                    <span class="badge bg-light text-dark">Koleksi Digital</span>
                </div>
                <div class="info-item">
                    <small class="text-muted d-block">Status</small>
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Tersedia
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form (Hidden) -->
<form id="delete-form" action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<style>
.detail-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
    display: block;
}

.detail-value {
    margin-bottom: 0;
    font-weight: 500;
}

.detail-group {
    padding-bottom: 1rem;
    border-bottom: 1px solid #f8f9fa;
}

.detail-group:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-item {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #667eea;
}

.book-cover-placeholder {
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    transform: perspective(1000px) rotateY(-5deg);
    transition: transform 0.3s ease;
}

.book-cover-placeholder:hover {
    transform: perspective(1000px) rotateY(0deg) scale(1.02);
}
</style>

<script>
function confirmDelete(id, title) {
    if (confirm(`Apakah Anda yakin ingin menghapus buku "${title}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endsection