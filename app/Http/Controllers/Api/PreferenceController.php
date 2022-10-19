<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use Illuminate\Http\Request;
use App\Repositories\PreferenceRepository;
use App\Http\Resources\PreferenceResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PreferenceRequest;
use App\Http\Resources\LocationResource;
use Exception;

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
     *  tags={"CliQ mode"},
     *  summary="Get list of user preference",
     *  description="Returns list of user preference",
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
            $preferences = $this->preferenceRepository->userPreferences($user_id);
            $data = $preferences ? new PreferenceResource($preferences) : null;

            return $this->sendResponse($data, 'User preferences');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/save-user-preference",
     *  operationId="saveUserPreference",
     *  tags={"CliQ mode"},
     *  summary="Save user preference",
     *  description="Save user preference",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="User Preference",
     *      @OA\JsonContent(
     *          required={"mode", "ageRange", "distance", "current_lat", "current_long", "interested_in", "show_more"},
     *          @OA\Property(property="mode", type="string", example="friendship"),
     *          @OA\Property(property="ageRange", type="string", example="18-30"),
     *          @OA\Property(property="distance", type="string", example="20"),
     *          @OA\Property(property="current_lat", type="string", example="21"),
     *          @OA\Property(property="current_long", type="string", example="2"),
     *          @OA\Property(property="interested_in", type="string", example="Male"),
     *          @OA\Property(property="show_more", type="boolean", example="true")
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

    public function saveUserPreference(PreferenceRequest $request)
    {
        try {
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
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Get(
     *  path="/location",
     *  operationId="userLocation",
     *  tags={"Location"},
     *  summary="Get user location",
     *  description="Returns user location",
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

    public function location()
    {
        try {
            $user_id = Auth::user()->id;
            $location = $this->preferenceRepository->userPreferences($user_id);
            $data = $location ? new LocationResource($location) : null;

            return $this->sendResponse($data, 'User location');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/save-location",
     *  operationId="saveLocation",
     *  tags={"Location"},
     *  summary="Save user location",
     *  description="Save user location",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="User location",
     *      @OA\JsonContent(
     *          required={"current_lat", "current_long"},
     *          @OA\Property(property="current_lat", type="string", example="21"),
     *          @OA\Property(property="current_long", type="string", example="2"),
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

    public function saveLocation(LocationRequest $request)
    {
        try {
            $data = [
                'user_id' => Auth::user()->id,
                'current_lat' => $request['current_lat'],
                'current_long' => $request['current_long'],
            ];

            $this->preferenceRepository->saveLocation($data);
            return $this->sendResponse(null, 'Location added successfully.');
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
