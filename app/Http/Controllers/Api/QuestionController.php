<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Repositories\QuestionRepository;
use App\Http\Resources\QuestionResource;

class QuestionController extends ApiController
{
    public function __construct(QuestionRepository $questionRepository)
    {
        $this->questionRepository = $questionRepository;
    }

    public function index(Request $request)
    {
        $request = $request->all();
        $filter = $request ? $request['filter'] : [];
        $questions = $this->questionRepository->questions($filter);
        $data = QuestionResource::collection($questions);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $data
        ]);
    }

    public function saveAnswers(Request $request)
    {
        $input = $request->all();
        $questions = $input ? $input['questions'] : [];
        $user_id = $input['user_id'];

        $this->questionRepository->saveAnswers($questions, $user_id);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => "Answers added successfully."
        ]);
    }
}
