<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnectionRequest;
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

    public function userConnect(ConnectionRequest $request)
    {
        try {
            $data = [
                "from_user_id" => Auth::user()->id,
                "to_user_id" => $request['user_id']
            ];

            $connect = $this->connectionRepository->userConnect($data);

            return $this->sendResponse($connect, 'Connection request sent');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
