<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use App\Repositories\InterestRepository;
use App\Http\Resources\InterestResource;

class InterestController extends ApiController
{
    public function __construct(InterestRepository $interestRepository)
    {
        $this->interestRepository = $interestRepository;
    }

    public function index(Request $request)
    {
        $request = $request->all();
        $filter = $request ? $request['filter'] : [];
        $interests = $this->interestRepository->interests($filter);
        $data = InterestResource::collection($interests);

        return $this->sendResponse($data, 'Interest list');
    }

    public function saveUserInterest(Request $request)
    {
        $input = $request->all();
        $interests = $input ? $input['interests'] : [];
        $user_id = $input['user_id'];

        $this->interestRepository->saveUserInterest($interests, $user_id);

        return $this->sendResponse(null, 'Interest added successfully.');
    }
}
