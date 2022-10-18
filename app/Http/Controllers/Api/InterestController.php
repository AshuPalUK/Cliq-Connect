<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Repositories\InterestRepository;
use App\Http\Resources\InterestResource;
use Illuminate\Support\Facades\Auth;
use Exception;

class InterestController extends ApiController
{
    public function __construct(InterestRepository $interestRepository)
    {
        $this->interestRepository = $interestRepository;
    }

    /**
     * @OA\Post(
     *  path="/interests",
     *  operationId="allInterests",
     *  tags={"Build a profile"},
     *  summary="Get list of interests",
     *  description="Returns list of all interests",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      description="Filter interests",
     *      @OA\JsonContent(
     *          required={"filter"},
     *          @OA\Property(
     *              property="filter",
     *              type="array",
     *              @OA\Items(
     *                  type="string"
     *              ),
     *              description="Interest filter by type"
     *          )
     *      )
     *  ),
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

    public function index(Request $request)
    {
        try {
            $request = $request->all();
            $filter = $request ? $request['filter'] : [];
            $interests = $this->interestRepository->interests($filter);
            $data = InterestResource::collection($interests);

            return $this->sendResponse($data, 'Interest list');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/save-user-interest",
     *  operationId="saveUserInterest",
     *  tags={"Build a profile"},
     *  summary="Save user Interest",
     *  description="Save Interest",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      @OA\JsonContent(
     *          required={"user_id"},
     *          @OA\Property(property="user_id", type="integer"),
     *          @OA\Property(
     *              property="interests",
     *              type="array",
     *              @OA\Items(
     *                  type="string"
     *              ),
     *          )
     *      )
     *  ),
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

    public function saveUserInterest(Request $request)
    {
        try {
            $input = $request->all();
            $interests = $input ? $input['interests'] : [];
            $user_id = Auth::user()->id;

            $this->interestRepository->saveUserInterest($interests, $user_id);
            return $this->sendResponse(null, 'Interest added successfully.');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
