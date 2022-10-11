<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Http\Resources\AnswerResource;
use App\Repositories\AnswerRepository;

class AnswerController extends ApiController
{
    public function __construct(AnswerRepository $answerRepository)
    {
        $this->answerRepository = $answerRepository;
    }

    public function fetchUserAnswers(Request $request)
    {
        $user_id = $request->all()['user_id'];

        $questions = $this->answerRepository->fetchUserAnswers($user_id);
        $data = AnswerResource::collection($questions);

        return $this->sendResponse($data, 'User answers');
    }
}
