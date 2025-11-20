<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Choice;
use App\Models\UserQuizAttempt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizService
{
    public function createQuiz(array $data)
    {
        return DB::transaction(function () use ($data) {
            $quiz = Quiz::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
            ]);

            foreach ($data['questions'] as $questionData) {
                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'question_text' => $questionData['text'],
                ]);

                foreach ($questionData['choices'] as $index => $choiceData) {
                    Choice::create([
                        'question_id' => $question->id,
                        'choice_text' => $choiceData['text'],
                        'is_correct' => $index == $questionData['correct_choice'],
                    ]);
                }
            }

            return $quiz;
        });
    }

    public function calculateScore(Quiz $quiz, array $answers)
    {
        $score = 0;
        foreach ($quiz->questions as $question) {
            $correctChoice = $question->choices->where('is_correct', true)->first();
            if ($correctChoice && isset($answers[$question->id]) && $answers[$question->id] == $correctChoice->id) {
                $score++;
            }
        }

        return UserQuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
        ]);
    }
}
