<!-- resources/views/admin/quizzes/attempts.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Nilai Quiz: {{ $quiz->title }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Nilai Quiz</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Quiz Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Peserta</h6>
                    <h3 class="mb-0">{{ $attempts->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Rata-rata Skor</h6>
                    <h3 class="mb-0">{{ round($attempts->avg('percentage'), 1) }}%</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Skor Tertinggi</h6>
                    <h3 class="mb-0">{{ $attempts->max('percentage') }}%</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Skor Terendah</h6>
                    <h3 class="mb-0">{{ $attempts->min('percentage') }}%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Attempts Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Peserta</th>
                            <th>Skor</th>
                            <th>Detail</th>
                            <th>Persentase</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attempts as $attempt)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    {{ $attempt->user->name }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $attempt->percentage >= 70 ? 'success' : ($attempt->percentage >= 50 ? 'warning' : 'danger') }}">
                                    {{ $attempt->score }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">
                                    Benar: {{ $attempt->score }} dari {{ $attempt->total_questions }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                        <div class="progress-bar bg-{{ $attempt->percentage >= 70 ? 'success' : ($attempt->percentage >= 50 ? 'warning' : 'danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ $attempt->percentage }}%"
                                             aria-valuenow="{{ $attempt->percentage }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <span class="text-{{ $attempt->percentage >= 70 ? 'success' : ($attempt->percentage >= 50 ? 'warning' : 'danger') }}">
                                        {{ $attempt->percentage }}%
                                    </span>
                                </div>
                            </td>
                            <td>{{ $attempt->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="avatar bg-light rounded-circle mb-3" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-chart-bar text-muted fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-2">Belum ada peserta</h6>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
        margin: 0;
    }

    .table thead th {
        background: rgba(79, 70, 229, 0.05);
        color: var(--primary-color);
        font-weight: 600;
        border: none;
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(0,0,0,0.05);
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

    /* Progress Bar Styles */
    .progress {
        background-color: rgba(0,0,0,0.05);
        border-radius: 3px;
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
