<!-- resources/views/user/quizzes/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Daftar Quiz</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Quiz</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($quizzes->isEmpty())
                        <div class="text-center py-5">
                            <div class="avatar bg-light rounded-circle mx-auto mb-3" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-clipboard-list text-muted fa-2x"></i>
                            </div>
                            <h5 class="text-muted">Belum ada quiz yang tersedia</h5>
                            <p class="text-muted mb-0">Silakan kembali nanti untuk melihat quiz yang tersedia</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Judul Quiz</th>
                                        <th>Deskripsi</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quizzes as $quiz)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-primary bg-opacity-10 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-question-circle text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $quiz->title }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-muted mb-0">{{ Str::limit($quiz->description, 100) }}</p>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('user.quizzes.show', $quiz) }}" class="btn btn-primary">
                                                    <i class="fas fa-play me-1"></i>
                                                    Kerjakan Quiz
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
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

    /* Table Styles */
    .table {
        margin-bottom: 0;
    }

    .table th {
        font-weight: 600;
        color: var(--bs-gray-700);
        border-bottom: 2px solid var(--bs-gray-200);
        padding: 1rem;
    }

    .table td {
        padding: 1rem;
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: var(--bs-gray-50);
    }

    /* Button Styles */
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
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
</style>
@endsection
