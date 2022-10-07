<?php

namespace App\Repositories;

use App\Models\{
    Answer
};

class AnswerRepository
{
    public $answer;

    public function __construct(answer $answer)
    {
        $this->answer = $answer;
    }

    public function fetchUserAnswers($user_id)
    {
        $query = Answer::with('question', 'question.options')->where('user_id', $user_id)->get();
        return $query;
    }
}
