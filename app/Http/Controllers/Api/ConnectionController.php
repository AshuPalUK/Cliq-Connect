<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnectionRequest;
use App\Http\Resources\ConnectionResource;
use App\Http\Resources\ConnectRequestResource;
use App\Repositories\ConnectionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class ConnectionController extends ApiController
{
    public function __construct(ConnectionRepository $connectionRepository)
    {
        $this->connectionRepository = $connectionRepository;
    }

    /**
     * @OA\Post(
     *  path="/connect-request",
     *  operationId="userConnectRequest",
     *  tags={"CliQ mode"},
     *  summary="Connect request",
     *  description="Save user Connect request",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="User connect request",
     *      @OA\JsonContent(
     *          required={"user_id"},
     *          @OA\Property(property="user_id", type="integer")
     *      )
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

    public function connectRequest(ConnectionRequest $request)
    {
        // User Connect Request
        try {
            $data = [
                "from_user_id" => Auth::user()->id,
                "to_user_id" => $request['user_id']
            ];

            $connect = $this->connectionRepository->connectRequest($data);
            $data = new ConnectRequestResource($connect);

            return $this->sendResponse($data, 'Connection request sent');
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Get(
     *  path="/connections",
     *  operationId="connections",
     *  tags={"User"},
     *  summary="Get list of connections",
     *  description="Returns list of connections",
     *  security={{ "api_key_security": {} }},
     *  @OA\Parameter(
     *      description="page",
     *      in="query",
     *      name="page",
     *      example="1",
     *         @OA\Schema(
     *             type="integer",
     *             format="int64"
     *         )
     *  ),
     *  @OA\Parameter(
     *      description="Number of records show on per page",
     *      in="query",
     *      name="perPage",
     *      example="10",
     *         @OA\Schema(
     *             type="integer",
     *             format="int64"
     *         )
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

    public function connections(Request $request)
    {
        // get user connections
        try {
            // user_connections
            $connections = $this->connectionRepository->connections($request->all());

            $response['totalRecord'] = $connections['totalRecord'];
            $response['totalPageCount'] = $connections['totalPageCount'];
            $response['currentPage'] = $connections['currentPage'];
            $response['items'] = ConnectionResource::collection($connections['data']);

            return $this->sendResponse($response, 'Connections');
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/disconnect-user",
     *  operationId="disconnectUser",
     *  tags={"User"},
     *  summary="Disconnect user",
     *  description="Save user disconnect request",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      @OA\JsonContent(
     *          required={"user_id"},
     *          @OA\Property(property="user_id", type="integer")
     *      )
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

    public function disconnectUser(ConnectionRequest $request)
    {
        try {
            $connect = $this->connectionRepository->disconnectUser($request);
            $data = new ConnectRequestResource($connect);

            return $this->sendResponse($data, 'Connection blocked successfully');
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/add-favorite",
     *  operationId="addFavorite",
     *  tags={"User"},
     *  summary="Add favorite user",
     *  description="Save user favorite",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      @OA\JsonContent(
     *          required={"user_id"},
     *          @OA\Property(property="user_id", type="integer")
     *      )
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

    public function addFavorite(ConnectionRequest $request)
    {
        try {
            $favorite = $this->connectionRepository->addFavorite($request);
            return $this->sendResponse(null, $favorite);
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
