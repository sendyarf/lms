<!-- resources/views/admin/quizzes/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">{{ $quiz->title }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Detail Quiz</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Edit Quiz
                    </a>
                    <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light">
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
                    <!-- Quiz Info -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi Quiz
                        </h5>
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Deskripsi</h6>
                            <p class="mb-0">{{ $quiz->description ?? 'Tidak ada deskripsi' }}</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h6 class="text-muted mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        Dibuat Pada
                                    </h6>
                                    <p class="mb-0">{{ $quiz->created_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h6 class="text-muted mb-2">
                                        <i class="fas fa-clock me-2"></i>
                                        Terakhir Diperbarui
                                    </h6>
                                    <p class="mb-0">{{ $quiz->updated_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Questions -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-question-circle me-2"></i>
                            Daftar Pertanyaan
                        </h5>
                        @foreach ($quiz->questions as $index => $question)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Pertanyaan #{{ $index + 1 }}</h6>
                                    <span class="badge bg-primary">{{ count($question->choices) }} Pilihan</span>
                                </div>
                                <p class="mb-3">{{ $question->question_text }}</p>
                                <div class="list-group">
                                    @foreach ($question->choices as $choice)
                                    <div class="list-group-item {{ $choice->is_correct ? 'bg-success bg-opacity-10 border-success' : '' }}">
                                        <div class="d-flex align-items-center">
                                            <div class="form-check me-2">
                                                <input class="form-check-input" type="radio" disabled {{ $choice->is_correct ? 'checked' : '' }}>
                                            </div>
                                            <span class="{{ $choice->is_correct ? 'text-success fw-bold' : '' }}">
                                                {{ $choice->choice_text }}
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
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
                        <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>
                            Edit Quiz
                        </a>
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i>
                            Hapus Quiz
                        </button>
                        <a href="{{ route('admin.quizzes.attempts', $quiz) }}" class="btn btn-outline-success">
                            <i class="fas fa-chart-bar me-2"></i>
                            Lihat Nilai
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quiz Stats -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-chart-pie text-info me-2"></i>
                        Statistik Quiz
                    </h5>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Total Pertanyaan</h6>
                        <h4 class="mb-0">{{ $quiz->questions->count() }}</h4>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Total Pilihan</h6>
                        <h4 class="mb-0">{{ $quiz->questions->sum(function($question) { return $question->choices->count(); }) }}</h4>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Status</h6>
                        <span class="badge bg-{{ $quiz->is_published ? 'success' : 'warning' }}">
                            {{ $quiz->is_published ? 'Published' : 'Draft' }}
                        </span>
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
                Apakah Anda yakin ingin menghapus quiz ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.quizzes.destroy', $quiz) }}" method="POST">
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

    /* List Group Styles */
    .list-group-item {
        border: 1px solid rgba(0,0,0,0.1);
        margin-bottom: 0.5rem;
        border-radius: 8px;
    }

    .list-group-item:last-child {
        margin-bottom: 0;
    }

    /* Form Check Styles */
    .form-check-input:checked {
        background-color: var(--bs-success);
        border-color: var(--bs-success);
    }
</style>
@endsection
