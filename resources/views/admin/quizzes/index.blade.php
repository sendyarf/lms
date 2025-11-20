<!-- resources/views/admin/quizzes/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Quiz</h1>
        <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Buat Quiz Baru
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Judul Quiz</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-question-circle text-primary"></i>
                                    </div>
                                    {{ $quiz->title }}
                                </div>
                            </td>
                            <td>{{ Str::limit($quiz->description, 50) }}</td>
                            <td>
                                <span class="badge bg-{{ $quiz->is_published ? 'success' : 'warning' }}">
                                    {{ $quiz->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $quiz->created_at->diffForHumans() }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.quizzes.show', $quiz) }}" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="confirmDelete('{{ route('admin.quizzes.destroy', $quiz) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <a href="{{ route('admin.quizzes.attempts', $quiz) }}" class="btn btn-sm btn-success" title="Lihat Nilai">
                                        <i class="fas fa-chart-bar"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="avatar bg-light rounded-circle mb-3" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-question-circle text-muted fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-2">Belum ada quiz</h6>
                                    <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-2"></i> Buat Quiz Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($quizzes instanceof \Illuminate\Pagination\LengthAwarePaginator && $quizzes->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $quizzes->links() }}
    </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus quiz ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(url) {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const form = document.getElementById('deleteForm');
        form.action = url;
        modal.show();
    }
</script>
@endpush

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

    .btn-sm {
        padding: 0.25rem 0.5rem;
    }

    .btn-group .btn {
        border-radius: 0;
    }

    .btn-group .btn:first-child {
        border-radius: 8px 0 0 8px;
    }

    .btn-group .btn:last-child {
        border-radius: 0 8px 8px 0;
    }

    /* Avatar Styles */
    .avatar {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Alert Styles */
    .alert {
        border: none;
        border-radius: 12px;
    }
</style>
@endsection
