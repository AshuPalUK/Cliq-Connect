<?php

namespace App\Repositories;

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
}
