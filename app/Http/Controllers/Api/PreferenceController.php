<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\PreferenceRepository;
use App\Http\Resources\PreferenceResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PreferenceRequest;

class PreferenceController extends ApiController
{
    public function __construct(PreferenceRepository $preferenceRepository)
    {
        $this->preferenceRepository = $preferenceRepository;
    }

    /**
     * @OA\Get(
     *  path="/user-preference",
     *  operationId="userPreference",
     *  tags={"Preference"},
     *  summary="Get list of user preference",
     *  description="Returns list of user preference",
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
        $user_id = Auth::user()->id;
        $preferences = $this->preferenceRepository->userPreferences($user_id);
        $data = $preferences ? new PreferenceResource($preferences) : null;

        return $this->sendResponse($data, 'User preferences');
    }

    public function saveUserPreference(PreferenceRequest $request)
    {
        $explodeAgeRange = explode('-', $request['ageRange']);
        $minAge = $explodeAgeRange[0];
        $maxAge = $explodeAgeRange[1];

        $data = [
            'user_id' => Auth::user()->id,
            'mode' => $request['mode'],
            'min_age' => $minAge,
            'max_age' => $maxAge,
            'distance' => $request['distance'],
            'current_lat' => $request['current_lat'],
            'current_long' => $request['current_long'],
            'interested_in' => $request['interested_in'],
            'show_more' => $request['show_more']
        ];

        $this->preferenceRepository->saveCliqMode($data);
        return $this->sendResponse(null, 'CliQ-mode added successfully.');
    }
}
