<!-- resources/views/user/materials/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Daftar Materi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Materi</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Materials List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($materials as $material)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-primary bg-opacity-10 rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-book text-primary"></i>
                                            </div>
                                            {{ $material->title }}
                                        </div>
                                    </td>
                                    <td>{{ Str::limit($material->description, 100) }}</td>
                                    <td>
                                        <a href="{{ route('user.materials.show', $material) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="avatar bg-light rounded-circle mb-3" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-book text-muted fa-2x"></i>
                                            </div>
                                            <h6 class="text-muted mb-2">Belum ada materi</h6>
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
