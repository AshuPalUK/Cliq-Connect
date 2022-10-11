<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Twilio\Rest\Client;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TwilioController extends ApiController
{
    //

    public function create(Request $request)
    {
        $data = [
            "mobile" => $request->mobile
        ];
        $token = getenv("TWILIO_AUTH_TOKEN");
        $twilio_sid = getenv("TWILIO_ACCOUNT_SID");
        $twilio_verify_sid = getenv("TWILIO_VERIFY_SID");
        $twilio = new Client($twilio_sid, $token);
        $twilio->verify->v2->services($twilio_verify_sid)
            ->verifications
            ->create($data['mobile'], "sms");
    }
    public function verify(Request $request)
    {
        $data = [
            "mobile" => $request->mobile,
            "otp_code" => $request->otp_code
        ];

        $token = getenv("TWILIO_AUTH_TOKEN");
        $twilio_sid = getenv("TWILIO_ACCOUNT_SID");
        $twilio_verify_sid = getenv("TWILIO_VERIFY_SID");

        $twilio = new Client($twilio_sid, $token);
        $options = [
            'code' => $data['otp_code'],
            'to' => $data['mobile']
        ];
        $verification = $twilio->verify->v2->services($twilio_verify_sid)
            ->verificationChecks
            ->create($options);
        if ($verification->valid) {
            $user = User::where('mobile', $data['mobile'])->update(['isVerifiyMobile' => true]);
            $success['user'] = $user;
            return $this->sendResponse($success, "Mobile number verified");
        }
        return $this->sendError('Invalid verification code entered!');
    }
}
