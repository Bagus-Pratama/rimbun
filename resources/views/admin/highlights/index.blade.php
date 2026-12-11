@extends('adminlte::page')

@section('title', 'Kelola Galeri Ruangan')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Kelola Galeri Ruangan</h1>
            <p class="text-muted small mb-0">Tambah atau hapus foto suasana kafe yang tampil di halaman utama.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Form Upload -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Upload Foto Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.highlights.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="image" class="form-label small text-muted">Pilih File Foto</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" required>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Format: JPG, PNG, WEBP (Maks. 2MB).</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-1"></i> Unggah Foto
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Foto -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Foto Galeri</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse($highlights as $item)
                            <div class="col-md-4 col-sm-6">
                                <div class="card border h-100">
                                    <div class="position-relative" style="aspect-ratio: 16/10; overflow: hidden; background: #f8f9fa;">
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="Galeri" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <div class="card-footer bg-white border-top-0 text-end p-2">
                                        <form action="{{ route('admin.highlights.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <p class="text-muted mb-0">Belum ada foto galeri yang diunggah.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection