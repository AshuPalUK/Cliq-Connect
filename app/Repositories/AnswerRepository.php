<?php

namespace App\Repositories;

use App\Models\{
    Answer
};
use Illuminate\Support\Facades\Auth;

class AnswerRepository
{
    public function fetchUserAnswers()
    {
        $user_id = Auth::user()->id;
        $query = Answer::with('question', 'question.options')->where('user_id', $user_id)->get();
        return $query;
    }
}
