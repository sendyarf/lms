<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\UserQuizAttempt;
use App\Http\Requests\User\Quiz\SubmitQuizRequest;
use App\Services\QuizService;
use Illuminate\Support\Facades\Auth;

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
        return view('user.quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        return view('user.quizzes.show', compact('quiz'));
    }

    public function submit(SubmitQuizRequest $request, Quiz $quiz)
    {
        $this->quizService->calculateScore($quiz, $request->validated()['answers']);

        return redirect()->route('user.quizzes.result', $quiz);
    }

    public function result(Quiz $quiz)
    {
        $attempt = UserQuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        return view('user.quizzes.result', compact('quiz', 'attempt'));
    }
}