<!-- resources/views/admin/quizzes/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Buat Quiz Baru</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Buat Quiz</li>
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
                    <form action="{{ route('admin.quizzes.store') }}" method="POST">
                        @csrf
                        
                        <!-- Judul Quiz -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>
                                Judul Quiz
                            </label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}"
                                   placeholder="Masukkan judul quiz"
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
                                Deskripsi Quiz
                            </label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4"
                                      placeholder="Tuliskan deskripsi quiz">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Pertanyaan -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-question-circle me-1"></i>
                                Pertanyaan
                            </label>
                            <div id="questions-container" class="mb-3">
                                <!-- Pertanyaan akan ditambahkan di sini menggunakan JavaScript -->
                            </div>
                            <button type="button" id="add-question" class="btn btn-outline-primary">
                                <i class="fas fa-plus me-2"></i>
                                Tambah Pertanyaan
                            </button>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Simpan Quiz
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
                        <h6 class="fw-bold">Judul Quiz</h6>
                        <p class="text-muted small">Gunakan judul yang deskriptif dan mudah dipahami. Contoh: "Quiz HTML Dasar"</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi Quiz</h6>
                        <p class="text-muted small">Jelaskan secara singkat apa yang akan diuji dalam quiz ini.</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">Pertanyaan</h6>
                        <p class="text-muted small">Tambahkan pertanyaan dan pilihan jawaban. Pastikan untuk memilih jawaban yang benar.</p>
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

    /* Question Card Styles */
    .question-card {
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 8px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .question-card:hover {
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>

@push('scripts')
<script>
    document.getElementById('add-question').addEventListener('click', function() {
        const container = document.getElementById('questions-container');
        const questionIndex = container.children.length;

        const questionHtml = `
            <div class="question-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            Pertanyaan ${questionIndex + 1}
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-question">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="mb-3">
                        <label for="questions[${questionIndex}][text]" class="form-label">Teks Pertanyaan</label>
                        <input type="text" 
                               name="questions[${questionIndex}][text]" 
                               class="form-control" 
                               placeholder="Masukkan pertanyaan"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilihan Jawaban</label>
                        <div id="choices-container-${questionIndex}">
                            <!-- Pilihan jawaban akan ditambahkan di sini -->
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary add-choice" data-question-index="${questionIndex}">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Pilihan
                        </button>
                    </div>
                    <div class="mb-3">
                        <label for="questions[${questionIndex}][correct_choice]" class="form-label">Pilihan yang Benar</label>
                        <select name="questions[${questionIndex}][correct_choice]" class="form-control" required>
                            <option value="">Pilih jawaban yang benar</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', questionHtml);
    });

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('add-choice')) {
            const questionIndex = event.target.getAttribute('data-question-index');
            const choicesContainer = document.getElementById(`choices-container-${questionIndex}`);
            const choiceIndex = choicesContainer.children.length;
            const selectElement = document.querySelector(`select[name="questions[${questionIndex}][correct_choice]"]`);

            const choiceHtml = `
                <div class="input-group mb-2">
                    <input type="text" 
                           name="questions[${questionIndex}][choices][${choiceIndex}][text]" 
                           class="form-control" 
                           placeholder="Pilihan ${choiceIndex + 1}" 
                           required>
                    <button type="button" class="btn btn-outline-danger remove-choice">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            choicesContainer.insertAdjacentHTML('beforeend', choiceHtml);

            // Add option to select
            const option = document.createElement('option');
            option.value = choiceIndex;
            option.textContent = `Pilihan ${choiceIndex + 1}`;
            selectElement.appendChild(option);
        }

        if (event.target.closest('.remove-question')) {
            event.target.closest('.question-card').remove();
        }

        if (event.target.closest('.remove-choice')) {
            const choiceElement = event.target.closest('.input-group');
            const questionIndex = choiceElement.closest('.question-card').querySelector('.add-choice').getAttribute('data-question-index');
            const choiceIndex = Array.from(choiceElement.parentElement.children).indexOf(choiceElement);
            
            // Remove choice
            choiceElement.remove();
            
            // Update select options
            const selectElement = document.querySelector(`select[name="questions[${questionIndex}][correct_choice]"]`);
            selectElement.innerHTML = '<option value="">Pilih jawaban yang benar</option>';
            
            // Rebuild options
            const choices = document.querySelectorAll(`#choices-container-${questionIndex} .input-group`);
            choices.forEach((choice, index) => {
                const option = document.createElement('option');
                option.value = index;
                option.textContent = `Pilihan ${index + 1}`;
                selectElement.appendChild(option);
            });
        }
    });
</script>
@endpush
@endsection
