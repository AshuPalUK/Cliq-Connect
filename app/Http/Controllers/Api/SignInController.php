<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SignInController extends ApiController
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'email|required',
                'password' => 'required'
            ]);

            $user = $this->userRepository->checkUserByEmail($request->email);
            if (!$user) {
                return $this->sendError('User does not exist', ['email' => $request->email], 401);
            }
            $credentials = request(['email', 'password']);
            if (!Auth::attempt($credentials)) {
                return $this->sendError('Unauthorized', $credentials, 401);
            }
            if (!Hash::check($request->password, $user->password, [])) {
                throw new \Exception('Error in Login');
            }
            $success['token'] = $user->createToken('authToken')->accessToken;
            $success['user_detail'] = $user;
            return $this->sendResponse($success, 'Successfully Login');
        } catch (ValidationException $error) {
            return $this->sendError($error->getMessage(), $error, 500);
        }
    }
}
