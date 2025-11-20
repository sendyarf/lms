<!-- resources/views/admin/materials/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">{{ $material->title }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.materials.index') }}">Materi</a></li>
                            <li class="breadcrumb-item active">Detail Materi</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Edit Materi
                    </a>
                    <a href="{{ route('admin.materials.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <!-- Video Player -->
                    <div class="ratio ratio-16x9 mb-4">
                        <iframe src="https://www.youtube.com/embed/{{ $material->content }}" 
                                allowfullscreen
                                class="rounded-3"></iframe>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-align-left me-2"></i>
                            Deskripsi Materi
                        </h5>
                        <p class="text-muted">{{ $material->description }}</p>
                    </div>

                    <!-- Metadata -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-calendar me-2"></i>
                                    Dibuat Pada
                                </h6>
                                <p class="mb-0">{{ $material->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-clock me-2"></i>
                                    Terakhir Diperbarui
                                </h6>
                                <p class="mb-0">{{ $material->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Tindakan Cepat
                    </h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>
                            Edit Materi
                        </a>
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i>
                            Hapus Materi
                        </button>
                    </div>
                </div>
            </div>

            <!-- Video Info -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        Informasi Video
                    </h5>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">URL Video</h6>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   value="https://www.youtube.com/watch?v={{ $material->content }}" 
                                   readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard(this)">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus materi ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.materials.destroy', $material) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Card Styles */
    .card {
        border: none;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border-radius: 12px;
    }

    /* Button Styles */
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-light {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
    }

    .btn-light:hover {
        background: #e9ecef;
    }

    /* Breadcrumb Styles */
    .breadcrumb {
        margin-bottom: 0;
    }

    .breadcrumb-item a {
        color: var(--bs-primary);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: var(--bs-secondary);
    }

    /* Form Control Styles */
    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }

    .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.1);
    }

    /* Video Player Styles */
    .ratio {
        border-radius: 12px;
        overflow: hidden;
    }

    iframe {
        border: none;
    }
</style>

@push('scripts')
<script>
    function copyToClipboard(button) {
        const input = button.closest('.input-group').querySelector('input');
        input.select();
        document.execCommand('copy');
        
        // Show feedback
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => {
            button.innerHTML = originalText;
        }, 2000);
    }

    // Extract YouTube video ID from URL
    function getYouTubeId(url) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }

    // Update iframe src with proper video ID
    document.addEventListener('DOMContentLoaded', function() {
        const iframe = document.querySelector('iframe');
        const currentSrc = iframe.getAttribute('src');
        const videoId = getYouTubeId(currentSrc);
        if (videoId) {
            iframe.setAttribute('src', `https://www.youtube.com/embed/${videoId}`);
        }
    });
</script>
@endpush
@endsection
