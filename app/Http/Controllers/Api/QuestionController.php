<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Models\{
    Question,
    QuestionOption
};
use App\Repositories\QuestionRepository;
use App\Http\Resources\QuestionResource;

class QuestionController extends ApiController
{
    public function __construct(QuestionRepository $questionRepository)
    {
        $this->questionRepository = $questionRepository;
    }

    public function index()
    {
        $questions = $this->questionRepository->questions();
        $data = QuestionResource::collection($questions);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $data
        ]);
    }
}
