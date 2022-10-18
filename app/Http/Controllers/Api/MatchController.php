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

    public function index()
    {
        try {
            $user_id = Auth::user()->id;
            $matches = $this->matchRepository->viewMatches($user_id);
            $data = MatchResource::collection($matches);

            return $this->sendResponse($data, 'View matches');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
