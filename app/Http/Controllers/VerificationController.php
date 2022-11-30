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
        $hasValidSig = $request->hasValidSignature();
        $user = User::findOrFail($user_id);

        if ($hasValidSig && !$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($request->user()));
        }
        $verified = $user->hasVerifiedEmail();

        $roles = $user->roles->pluck('name')->toArray();

        if ($user && !empty($roles) && in_array(User::ROLE_SUPER_ADMIN, $roles)) {
            return redirect()->route('login')->with('message', "Email is verified, try to login");
        }

        return view("mails.verifyEmail", compact(['user', 'verified', 'hasValidSig']));

        // return redirect($this->redirectPath())->with('verified', true);
        // return redirect()->away('app://open'); // The deep link
        // return $this->sendResponse($user->email, "User email is verified.Please open mobile app and login");
    }
    public function resend(Request $request)
    {
        $user = User::findOrFail($request->id);

        if ($user->hasVerifiedEmail()) {
            return redirect()->back()->with('verifyMessage', "Email already verified.");
        }

        $user->sendEmailVerificationNotification();

        return redirect()->back()->with('verifyMessage', "A fresh verification link has been sent to your email address.");
    }
}
