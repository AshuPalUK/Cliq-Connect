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

    /**
     * @OA\Post(
     *  path="/user/sign-in",
     *  operationId="SignIn",
     *  tags={"User"},
     *  summary="User Login",
     *  description="User login",
     *  @OA\RequestBody(
     *      required=true,
     *      description="User login with email and password",
     *      @OA\JsonContent(
     *          required={"email","password"},
     *          @OA\Property(property="email", type="string", example="abc@test.com"),
     *          @OA\Property(property="password", type="string", example="password"),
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
            if (!$user->hasVerifiedEmail()) {
                return $this->sendError("Please verify your email address by clicking the link in the email sent.", ['email' => $user->email], 401);
            }
            $credentials = request(['email', 'password']);
            if (!Auth::attempt($credentials)) {
                return $this->sendError('Invalid credentials', $credentials, 401);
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
