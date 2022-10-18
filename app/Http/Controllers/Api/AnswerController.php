<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Http\Resources\AnswerResource;
use App\Repositories\AnswerRepository;
use Illuminate\Support\Facades\Auth;
use Exception;

class AnswerController extends ApiController
{
    public function __construct(AnswerRepository $answerRepository)
    {
        $this->answerRepository = $answerRepository;
    }

    /**
     * @OA\Get(
     *  path="/fetch-user-answers",
     *  operationId="userProfileAnswers",
     *  tags={"Build a profile"},
     *  summary="Get user profile answers",
     *  description="Returns user profile answers",
     *  security={{ "api_key_security": {} }},
     *  @OA\Response(
     *       response=200,
     *       description="Response",
     *       @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean",format="true|false"),
     *          @OA\Property(property="data", type="object"),
     *          @OA\Property(property="message", type="string"),
     *       )
     *  )
     *  )
     */

    public function fetchUserAnswers()
    {
        try {
            $user_id = Auth::user()->id;
            $questions = $this->answerRepository->fetchUserAnswers($user_id);
            $data = AnswerResource::collection($questions);

            return $this->sendResponse($data, 'User answers');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
