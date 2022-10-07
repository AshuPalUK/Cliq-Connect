<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\AnswerResource;
use App\Repositories\AnswerRepository;

class AnswerController extends Controller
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

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $data
        ]);
    }
}
