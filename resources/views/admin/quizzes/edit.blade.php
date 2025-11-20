<!-- resources/views/admin/quizzes/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Edit Quiz</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.quizzes.index') }}">Quiz</a></li>
                            <li class="breadcrumb-item active">Edit Quiz</li>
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
                    <form action="{{ route('admin.quizzes.update', $quiz) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Quiz Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>
                                Judul Quiz
                            </label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $quiz->title) }}"
                                   placeholder="Masukkan judul quiz"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Quiz Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>
                                Deskripsi Quiz
                            </label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4"
                                      placeholder="Tuliskan deskripsi quiz">{{ old('description', $quiz->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Questions -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-question-circle me-2"></i>
                                Daftar Pertanyaan
                            </h5>
                            <div id="questions-container">
                                @foreach ($quiz->questions as $questionIndex => $question)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Pertanyaan #{{ $questionIndex + 1 }}</h6>
                                            <button type="button" class="btn btn-sm btn-danger delete-question" data-question-index="{{ $questionIndex }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Teks Pertanyaan</label>
                                            <input type="text" 
                                                   name="questions[{{ $questionIndex }}][text]" 
                                                   class="form-control @error('questions.'.$questionIndex.'.text') is-invalid @enderror" 
                                                   value="{{ old('questions.'.$questionIndex.'.text', $question->question_text) }}"
                                                   required>
                                            @error('questions.'.$questionIndex.'.text')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Pilihan Jawaban</label>
                                            <div id="choices-container-{{ $questionIndex }}">
                                                @foreach ($question->choices as $choiceIndex => $choice)
                                                <div class="input-group mb-2">
                                                    <div class="input-group-text">
                                                        <input class="form-check-input mt-0" 
                                                               type="radio" 
                                                               name="questions[{{ $questionIndex }}][correct_choice]" 
                                                               value="{{ $choiceIndex }}"
                                                               {{ $choice->is_correct ? 'checked' : '' }}
                                                               required>
                                                    </div>
                                                    <input type="text" 
                                                           name="questions[{{ $questionIndex }}][choices][{{ $choiceIndex }}][text]" 
                                                           class="form-control @error('questions.'.$questionIndex.'.choices.'.$choiceIndex.'.text') is-invalid @enderror" 
                                                           value="{{ old('questions.'.$questionIndex.'.choices.'.$choiceIndex.'.text', $choice->choice_text) }}"
                                                           placeholder="Pilihan {{ $choiceIndex + 1 }}"
                                                           required>
                                                    <button type="button" class="btn btn-outline-danger delete-choice">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    @error('questions.'.$questionIndex.'.choices.'.$choiceIndex.'.text')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-primary add-choice" data-question-index="{{ $questionIndex }}">
                                                <i class="fas fa-plus me-1"></i> Tambah Pilihan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary" id="add-question">
                                <i class="fas fa-plus me-1"></i> Tambah Pertanyaan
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
                        <h6 class="fw-bold">Judul Quiz</h6>
                        <p class="text-muted small">Gunakan judul yang deskriptif dan mudah dipahami. Contoh: "Quiz Pengenalan HTML"</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi Quiz</h6>
                        <p class="text-muted small">Jelaskan secara singkat apa yang akan diuji dalam quiz ini.</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold">Pertanyaan</h6>
                        <p class="text-muted small">Setiap pertanyaan harus memiliki minimal 2 pilihan jawaban dan satu jawaban yang benar.</p>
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

    /* Form Control Styles */
    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }

    .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.1);
    }

    .form-control-lg {
        font-size: 1.1rem;
    }

    /* Input Group Styles */
    .input-group-text {
        border-radius: 8px 0 0 8px;
        border: 1px solid rgba(0,0,0,0.1);
        border-right: none;
    }

    .input-group .form-control {
        border-radius: 0;
    }

    .input-group .btn {
        border-radius: 0 8px 8px 0;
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

@push('scripts')
<script>
    // Add new question
    document.getElementById('add-question').addEventListener('click', function() {
        const questionsContainer = document.getElementById('questions-container');
        const questionIndex = questionsContainer.children.length;
        
        const questionHtml = `
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Pertanyaan #${questionIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger delete-question" data-question-index="${questionIndex}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teks Pertanyaan</label>
                        <input type="text" 
                               name="questions[${questionIndex}][text]" 
                               class="form-control" 
                               placeholder="Masukkan pertanyaan"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilihan Jawaban</label>
                        <div id="choices-container-${questionIndex}">
                            <div class="input-group mb-2">
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" 
                                           type="radio" 
                                           name="questions[${questionIndex}][correct_choice]" 
                                           value="0"
                                           required>
                                </div>
                                <input type="text" 
                                       name="questions[${questionIndex}][choices][0][text]" 
                                       class="form-control" 
                                       placeholder="Pilihan 1"
                                       required>
                                <button type="button" class="btn btn-outline-danger delete-choice">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="input-group mb-2">
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" 
                                           type="radio" 
                                           name="questions[${questionIndex}][correct_choice]" 
                                           value="1"
                                           required>
                                </div>
                                <input type="text" 
                                       name="questions[${questionIndex}][choices][1][text]" 
                                       class="form-control" 
                                       placeholder="Pilihan 2"
                                       required>
                                <button type="button" class="btn btn-outline-danger delete-choice">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary add-choice" data-question-index="${questionIndex}">
                            <i class="fas fa-plus me-1"></i> Tambah Pilihan
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        questionsContainer.insertAdjacentHTML('beforeend', questionHtml);
    });

    // Add new choice
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('add-choice')) {
            const questionIndex = event.target.getAttribute('data-question-index');
            const choicesContainer = document.getElementById(`choices-container-${questionIndex}`);
            const choiceIndex = choicesContainer.children.length;
            
            const choiceHtml = `
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input class="form-check-input mt-0" 
                               type="radio" 
                               name="questions[${questionIndex}][correct_choice]" 
                               value="${choiceIndex}"
                               required>
                    </div>
                    <input type="text" 
                           name="questions[${questionIndex}][choices][${choiceIndex}][text]" 
                           class="form-control" 
                           placeholder="Pilihan ${choiceIndex + 1}"
                           required>
                    <button type="button" class="btn btn-outline-danger delete-choice">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            choicesContainer.insertAdjacentHTML('beforeend', choiceHtml);
        }
    });

    // Delete question
    document.addEventListener('click', function(event) {
        if (event.target.closest('.delete-question')) {
            const questionCard = event.target.closest('.card');
            questionCard.remove();
            updateQuestionNumbers();
        }
    });

    // Delete choice
    document.addEventListener('click', function(event) {
        if (event.target.closest('.delete-choice')) {
            const choiceGroup = event.target.closest('.input-group');
            const questionIndex = choiceGroup.closest('.card').querySelector('.add-choice').getAttribute('data-question-index');
            choiceGroup.remove();
            updateRadioValues(questionIndex);
        }
    });

    // Update question numbers
    function updateQuestionNumbers() {
        const questions = document.querySelectorAll('#questions-container .card');
        questions.forEach((question, index) => {
            question.querySelector('h6').textContent = `Pertanyaan #${index + 1}`;
        });
    }

    // Update radio button values
    function updateRadioValues(questionIndex) {
        const choices = document.querySelectorAll(`#choices-container-${questionIndex} .input-group`);
        choices.forEach((choice, index) => {
            const radio = choice.querySelector('input[type="radio"]');
            radio.value = index;
        });
    }
</script>
@endpush
@endsection
