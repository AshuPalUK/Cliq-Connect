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
}
