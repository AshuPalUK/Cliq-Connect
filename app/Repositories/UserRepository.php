<?php

namespace App\Repositories;

use App\Models\User;
use App\Interfaces\UserInterface;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    // Use ResponseAPI Trait in this repository


    public function getUserById($id)
    {
        $user = User::find($id);
        return $user;
    }

    /*
        User Create|Update
    */
    public function requestUser(array $data)
    {
        $user = User::create($data);
        // $user->sendEmailVerificationNotification();
        return $user;
    }

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();
        if (!$user || !$token = Auth::attempt($data)) {
            return $user;
        }
    }

    public function checkUserByEmail($email)
    {
        $user = User::all()->where('email', $email)->first();
        return $user;
    }
    public function updateVerifyMobile(array $data)
    {
        $user = User::where('mobile', $data['mobile'])->update(['isVerifiyMobile' => true]);

        return $user;
    }
}
