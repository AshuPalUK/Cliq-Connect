<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\MatchRepository;
use Illuminate\Support\Facades\Auth;
use Exception;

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

            return $this->sendResponse($matches, 'User matches');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
