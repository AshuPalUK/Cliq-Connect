<?php

namespace App\Repositories;

use App\Models\Question;

class QuestionRepository
{
    public $question;

    public function __construct(Question $question)
    {
        $this->question = $question;
    }

    public function questions()
    {
        return $this->question->with('options')->get();
    }
}
