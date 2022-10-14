<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotRequest;

class ForgotController extends ApiController
{
    //
    public function forgot(ForgotRequest $request)
    {
        $email = $request->input('email');
        if (User::where('email', $email)->doesntExist()) {
            return $this->sendError('User does not exists');
        }
        $token = Str::random(10);
        //send mail

        return $this->sendResponse($email, "Reset Link has been sent to your email");

        try {
            DB::table('password_resets')->insert([
                'email' => $email,
                'token' => $token
            ]);
        } catch (Exception $exception) {
            $this->sendError($exception->getMessage());
        }
    }
}
