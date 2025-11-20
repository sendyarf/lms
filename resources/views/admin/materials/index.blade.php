<!-- resources/views/admin/materials/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Materi</h1>
        <a href="{{ route('admin.materials.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Tambah Materi
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materials as $material)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-book text-primary"></i>
                                    </div>
                                    {{ $material->title }}
                                </div>
                            </td>
                            <td>{{ Str::limit($material->description, 50) }}</td>
                            <td>
                                <span class="badge bg-{{ $material->is_published ? 'success' : 'warning' }}">
                                    {{ $material->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $material->created_at->diffForHumans() }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.materials.show', $material) }}" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" title="Hapus" onclick="confirmDelete('{{ route('admin.materials.destroy', $material) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="avatar bg-light rounded-circle mb-3" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-book text-muted fa-2x"></i>
                                    </div>
                                    <h6 class="text-muted mb-2">Belum ada materi</h6>
                                    <a href="{{ route('admin.materials.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-2"></i> Tambah Materi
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

    @if($materials->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $materials->links() }}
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
                Apakah Anda yakin ingin menghapus materi ini?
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
@endsection
