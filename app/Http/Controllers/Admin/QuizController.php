<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Http\Requests\Admin\Quiz\StoreQuizRequest;
use App\Http\Requests\Admin\Quiz\UpdateQuizRequest;
use App\Services\QuizService;

class QuizController extends Controller
{
    protected $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->quizService = $quizService;
    }

    public function index()
    {
        $quizzes = Quiz::all();
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('admin.quizzes.create');
    }

    public function store(StoreQuizRequest $request)
    {
        $this->quizService->createQuiz($request->validated());

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz berhasil dibuat!');
    }

    public function show(Quiz $quiz)
    {
        return view('admin.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        return view('admin.quizzes.edit', compact('quiz'));
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz)
    {
        $quiz->update($request->validated());

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz berhasil diperbarui!');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz berhasil dihapus!');
    }

    public function showAttempts(Quiz $quiz)
    {
        $attempts = $quiz->attempts()->with('user')->get();

        $attempts->each(function ($attempt) use ($quiz) {
            $totalQuestions = $quiz->questions->count();
            $correctAnswers = $attempt->score;
            $percentage = ($correctAnswers / $totalQuestions) * 100;

            $attempt->total_questions = $totalQuestions;
            $attempt->percentage = round($percentage, 2);
        });

        return view('admin.quizzes.attempts', compact('quiz', 'attempts'));
    }
}