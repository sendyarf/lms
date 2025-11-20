<!-- resources/views/user/quizzes/show.blade.php -->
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
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Detail</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('user.quizzes.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Quiz Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar bg-primary bg-opacity-10 rounded-circle me-3" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-question-circle text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $quiz->title }}</h5>
                            <p class="text-muted mb-0">{{ $quiz->description }}</p>
                        </div>
                    </div>

                    <form action="{{ route('user.quizzes.submit', $quiz) }}" method="POST">
                        @csrf
                        @foreach ($quiz->questions as $index => $question)
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar bg-light rounded-circle me-3" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            <span class="text-primary fw-bold">{{ $index + 1 }}</span>
                                        </div>
                                        <h6 class="mb-0">{{ $question->question_text }}</h6>
                                    </div>
                                    
                                    <div class="choices-container">
                                        @foreach ($question->choices as $choice)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" 
                                                       type="radio" 
                                                       name="answers[{{ $question->id }}]" 
                                                       id="choice-{{ $choice->id }}" 
                                                       value="{{ $choice->id }}" 
                                                       required>
                                                <label class="form-check-label" for="choice-{{ $choice->id }}">
                                                    {{ $choice->choice_text }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-light rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-clock text-muted"></i>
                                </div>
                                <span class="text-muted">Selesaikan quiz sebelum waktu habis</span>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>
                                Submit Jawaban
                            </button>
                        </div>
                    </form>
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

    /* Form Check Styles */
    .form-check {
        padding-left: 2rem;
    }

    .form-check-input {
        width: 1.2rem;
        height: 1.2rem;
        margin-top: 0.2rem;
        border: 2px solid var(--bs-gray-300);
    }

    .form-check-input:checked {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
    }

    .form-check-label {
        padding-left: 0.5rem;
        cursor: pointer;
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

    /* Choices Container */
    .choices-container {
        padding-left: 1rem;
    }
</style>
@endsection
