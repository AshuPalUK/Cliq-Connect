<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerificationController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        // $this->middleware('signed')->only('verify');
        // $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
    public function verifyEmail($user_id, Request $request)
    {

        $linkexpired = $request->hasValidSignature();
        // if (!$linkexpired) {
        //     return view("mails.verifyEmail", compact('linkexpired'));
        //     // return response()->json(["msg" => "Invalid/Expired url provided."], 401);
        // }

        $user = User::findOrFail($user_id);

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($request->user()));
        }
        $verified = $user->hasVerifiedEmail();
        return view("mails.verifyEmail", compact(['user', 'verified', 'linkexpired']));

        // return redirect($this->redirectPath())->with('verified', true);
        // return redirect()->away('app://open'); // The deep link
        // return $this->sendResponse($user->email, "User email is verified.Please open mobile app and login");
    }
    public function resend()
    {
        if (auth()->user()->hasVerifiedEmail()) {
            return response()->json(["msg" => "Email already verified."], 400);
        }

        auth()->user()->sendEmailVerificationNotification();

        return response()->json(["msg" => "Email verification link sent on your email id"]);
    }
}
