<!-- resources/views/admin/materials/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Edit Materi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.materials.index') }}">Materi</a></li>
                            <li class="breadcrumb-item active">Edit Materi</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.materials.update', $material) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Judul Materi -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>
                                Judul Materi
                            </label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $material->title) }}"
                                   placeholder="Masukkan judul materi"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>
                                Deskripsi Materi
                            </label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4"
                                      placeholder="Tuliskan deskripsi materi">{{ old('description', $material->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- URL Video -->
                        <div class="mb-4">
                            <label for="content" class="form-label">
                                <i class="fab fa-youtube me-1"></i>
                                URL Video YouTube
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-link"></i>
                                </span>
                                <input type="url" 
                                       name="content" 
                                       class="form-control @error('content') is-invalid @enderror"
                                       value="{{ old('content', 'https://www.youtube.com/watch?v=' . $material->content) }}" 
                                       placeholder="https://www.youtube.com/watch?v=VIDEO_ID"
                                       required>
                                @error('content')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Masukkan URL video YouTube yang valid
                            </small>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.materials.index') }}" class="btn btn-light">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Panduan Pengisian
                    </h5>
                    <div class="mb-4">
                        <h6 class="fw-bold">Judul Materi</h6>
                        <p class="text-muted small">Gunakan judul yang deskriptif dan mudah dipahami. Contoh: "Pengenalan HTML Dasar"</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi Materi</h6>
                        <p class="text-muted small">Jelaskan secara singkat apa yang akan dipelajari dalam materi ini.</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">URL Video</h6>
                        <p class="text-muted small">Pastikan menggunakan format URL YouTube yang benar:</p>
                        <code class="d-block bg-light p-2 rounded">
                            https://www.youtube.com/watch?v=VIDEO_ID
                        </code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Form Styles */
    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.1);
    }

    .form-control-lg {
        font-size: 1.1rem;
    }

    .input-group-text {
        border-radius: 8px 0 0 8px;
        border: 1px solid rgba(0,0,0,0.1);
        border-right: none;
    }

    .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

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

    /* Help Card Styles */
    code {
        font-size: 0.875em;
        color: #d63384;
    }
</style>

@push('scripts')
<script>
    // Preview URL when pasted
    document.querySelector('input[name="content"]').addEventListener('paste', function(e) {
        setTimeout(() => {
            validateYouTubeUrl(this.value);
        }, 100);
    });

    function validateYouTubeUrl(url) {
        if (url.includes('youtube.com/watch?v=') || url.includes('youtu.be/')) {
            this.classList.remove('is-invalid');
        } else {
            this.classList.add('is-invalid');
        }
    }
</script>
@endpush
@endsection
