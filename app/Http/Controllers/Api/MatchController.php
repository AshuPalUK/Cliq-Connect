<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\MatchRepository;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Http\Resources\MatchResource;

class MatchController extends ApiController
{
    public function __construct(MatchRepository $matchRepository)
    {
        $this->matchRepository = $matchRepository;
    }

    /**
     * @OA\Get(
     *  path="/view-recommendations",
     *  operationId="viewRecommendations",
     *  tags={"CliQ mode"},
     *  summary="Get list of recommendations",
     *  description="Returns list of recommendations",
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

    public function index()
    {
        try {
            $user_id = Auth::user()->id;
            $matches = $this->matchRepository->viewMatches($user_id);
            $data = MatchResource::collection($matches);

            return $this->sendResponse($data, 'View recommendations');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
