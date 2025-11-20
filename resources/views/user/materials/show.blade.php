<!-- resources/views/user/materials/show.blade.php -->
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
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.materials.index') }}">Materi</a></li>
                            <li class="breadcrumb-item active">Detail</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('user.materials.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Material Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar bg-primary bg-opacity-10 rounded-circle me-3" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $material->title }}</h5>
                            <p class="text-muted mb-0">{{ $material->description }}</p>
                        </div>
                    </div>

                    <!-- Video Player -->
                    <div class="ratio ratio-16x9 mb-4">
                        <iframe src="https://www.youtube.com/embed/{{ $material->content }}" 
                                allowfullscreen
                                class="rounded-3"></iframe>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-clock text-muted"></i>
                            </div>
                            <span class="text-muted">Diperbarui {{ $material->updated_at->diffForHumans() }}</span>
                        </div>
                        <a href="{{ route('user.materials.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali ke Daftar Materi
                        </a>
                    </div>
                </div>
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

    /* Avatar Styles */
    .avatar {
        display: flex;
        align-items: center;
        justify-content: center;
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
