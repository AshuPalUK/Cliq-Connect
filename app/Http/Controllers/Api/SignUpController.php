<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\UserRequest;
use App\Repositories\UserRepository;

class SignUpController extends ApiController
{

    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }


    public function register(UserRequest $request)
    {
        $user = $this->userRepository->requestUser($request->all());
        $token = $user->createToken('token')->accessToken;
        $success = [
            'token' => $token,
            'user' => $user
        ];
        return $this->sendResponse($success, 'User Created');
    }
}
