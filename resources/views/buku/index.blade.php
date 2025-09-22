@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="h2 mb-1">
                <i class="bi bi-collection text-primary me-2"></i>Koleksi Buku
            </h1>
            <p class="text-muted mb-0">Kelola dan jelajahi koleksi buku digital Anda</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
            </a>
        </div>
    </div>
</div>

<!-- Search Form - Always visible -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('buku.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="search" class="form-label">
                            <i class="bi bi-search me-1"></i>Cari Buku
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Judul, penulis, ISBN...">
                    </div>
                    <div class="col-md-2">
                        <label for="filter_by" class="form-label">Filter</label>
                        <select class="form-select" id="filter_by" name="filter_by">
                            <option value="all" {{ request('filter_by') == 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="judul" {{ request('filter_by') == 'judul' ? 'selected' : '' }}>Judul</option>
                            <option value="penulis" {{ request('filter_by') == 'penulis' ? 'selected' : '' }}>Penulis</option>
                            <option value="isbn" {{ request('filter_by') == 'isbn' ? 'selected' : '' }}>ISBN</option>
                            <option value="tahun_terbit" {{ request('filter_by') == 'tahun_terbit' ? 'selected' : '' }}>Tahun</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="sort_by" class="form-label">Urutkan</label>
                        <select class="form-select" id="sort_by" name="sort_by">
                            <option value="id" {{ request('sort_by') == 'id' || !request('sort_by') ? 'selected' : '' }}>ID</option>
                            <option value="judul" {{ request('sort_by') == 'judul' ? 'selected' : '' }}>Judul</option>
                            <option value="penulis" {{ request('sort_by') == 'penulis' ? 'selected' : '' }}>Penulis</option>
                            <option value="tahun_terbit" {{ request('sort_by') == 'tahun_terbit' ? 'selected' : '' }}>Tahun</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-1"></i>Reset
                            </a>
                            <a href="{{ route('buku.create') }}" class="btn btn-success ms-auto">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Buku
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(count($books) > 0)
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3 class="mb-1">{{ $statistics['total_books'] }}</h3>
                <p class="mb-0"><i class="bi bi-book me-1"></i>Total Buku</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3 class="mb-1">
                    @php
                        $penulisList = [];
                        foreach($books as $book) {
                            $penulisList[] = $book->penulis;
                        }
                        echo count(array_unique($penulisList));
                    @endphp
                </h3>
                <p class="mb-0"><i class="bi bi-person me-1"></i>Penulis Unik</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3 class="mb-1">
                    @php
                        $tahunList = [];
                        foreach($books as $book) {
                            $tahunList[] = $book->tahun_terbit;
                        }
                        $minTahun = !empty($tahunList) ? min($tahunList) : date('Y');
                        echo date('Y') - $minTahun + 1;
                    @endphp
                </h3>
                <p class="mb-0"><i class="bi bi-calendar me-1"></i>Rentang Tahun</p>
            </div>
        </div>
    </div>
@endif

@if(count($books) == 0)
    <div class="text-center py-5">
        <div class="card border-0" style="background: rgba(255,255,255,0.7);">
            <div class="card-body py-5">
                @if(request('search') || request('filter_by') != 'all')
                    <!-- No search results -->
                    <i class="bi bi-search display-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">Tidak Ada Hasil</h3>
                    <p class="text-muted mb-4">
                        Tidak ditemukan buku yang sesuai dengan pencarian 
                        @if(request('search'))
                            <strong>"{{ request('search') }}"</strong>
                        @endif
                        @if(request('filter_by') != 'all')
                            dalam kategori <strong>{{ request('filter_by') }}</strong>
                        @endif
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-clockwise me-2"></i>Lihat Semua Buku
                        </a>
                        <a href="{{ route('buku.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
                        </a>
                    </div>
                @else
                    <!-- Empty collection -->
                    <i class="bi bi-book display-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">Koleksi Masih Kosong</h3>
                    <p class="text-muted mb-4">Mulai membangun perpustakaan digital Anda dengan menambahkan buku pertama.</p>
                    <a href="{{ route('buku.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Buku Pertama
                    </a>
                @endif
            </div>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($books as $buku)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 book-card">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="book-icon">
                                <i class="bi bi-book-fill text-primary fs-3"></i>
                            </div>
                            <span class="badge bg-light text-dark">{{ $buku->tahun_terbit }}</span>
                        </div>
                        
                        <h5 class="card-title mb-2 text-truncate" title="{{ $buku->judul }}">
                            {{ $buku->judul }}
                        </h5>
                        
                        <div class="mb-3">
                            <p class="text-muted mb-1">
                                <i class="bi bi-person me-1"></i>
                                <strong>{{ $buku->penulis }}</strong>
                            </p>
                            <p class="text-muted mb-1 small">
                                <i class="bi bi-upc me-1"></i>
                                ISBN: {{ $buku->isbn }}
                            </p>
                        </div>
                        
                        @if($buku->deskripsi)
                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                {{ Str::limit($buku->deskripsi, 80) }}
                            </p>
                        @else
                            <div class="flex-grow-1"></div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="d-grid gap-2">
                            <div class="btn-group" role="group">
                                <a href="{{ route('buku.show', $buku->id) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                <a href="{{ route('buku.edit', $buku->id) }}" 
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm" 
                                        onclick="confirmDelete({{ $buku->id }}, '{{ $buku->judul }}')">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="delete-form" action="" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection

@section('scripts')
<script>
function confirmDelete(id, title) {
    if (confirm(`Apakah Anda yakin ingin menghapus buku "${title}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
        const form = document.getElementById('delete-form');
        form.action = `/buku/${id}`;
        form.submit();
    }
}

// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.book-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>
@endsection