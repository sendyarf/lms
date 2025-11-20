<!-- resources/views/user/quizzes/result.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Hasil Quiz</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Hasil</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Result Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="text-center mb-5">
                        <div class="avatar bg-primary bg-opacity-10 rounded-circle mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-trophy text-primary fa-2x"></i>
                        </div>
                        <h3 class="mb-2">{{ $quiz->title }}</h3>
                        <p class="text-muted mb-4">Quiz telah selesai dikerjakan</p>
                        
                        <div class="d-flex justify-content-center align-items-center mb-4">
                            <div class="score-circle bg-primary bg-opacity-10 rounded-circle me-3" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <div class="text-center">
                                    <h2 class="mb-0 text-primary">{{ $attempt->score }}</h2>
                                    <small class="text-muted">dari {{ $quiz->questions->count() }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="progress mb-4" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: {{ ($attempt->score / $quiz->questions->count()) * 100 }}%" 
                                 aria-valuenow="{{ ($attempt->score / $quiz->questions->count()) * 100 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('user.quizzes.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali ke Daftar Quiz
                            </a>
                            <a href="{{ route('user.quizzes.show', $quiz) }}" class="btn btn-primary">
                                <i class="fas fa-redo me-1"></i>
                                Coba Lagi
                            </a>
                        </div>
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

    /* Progress Bar Styles */
    .progress {
        border-radius: 4px;
        background-color: var(--bs-gray-200);
    }

    .progress-bar {
        border-radius: 4px;
    }

    /* Score Circle Styles */
    .score-circle {
        border: 2px solid var(--bs-primary);
    }
</style>
@endsection
