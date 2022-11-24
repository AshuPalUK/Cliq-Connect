<?php

namespace App\Repositories;

use Illuminate\Support\Carbon;
use App\Models\UserMobileVerify;

class UserMobileVerifyRepository
{
    public function create(array $data)
    {
        $userMobileVerify = UserMobileVerify::create($data);
        return $userMobileVerify;
    }
    public function verifySMSCode(array $data)
    {
        $userMobileVerify = UserMobileVerify::where('otp_code', $data['otp_code'])->where('mobile', $data['mobile'])->first();
        return $userMobileVerify;
    }
    public function isOTPCodeExpired(array $data)
    {
        $userVerify = UserMobileVerify::where('mobile', $data['mobile'])->first();
        return $userVerify->created_at->diffInSeconds(Carbon::now()) > 300 ? true : false;
    }
}
