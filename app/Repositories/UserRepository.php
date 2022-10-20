<?php

namespace App\Repositories;

use App\Models\User;
use App\Interfaces\UserInterface;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class UserRepository
{
    // Use ResponseAPI Trait in this repository


    public function getUserById($id)
    {

        $user = User::findOrFail($id);
        return $user;
    }

    /*
        User Create|Update
    */
    public function requestUser(array $data)
    {
        $user = User::create($data);
        // event(new Registered($user));
        // Auth::login($user);
        $user->sendEmailVerificationNotification();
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
        $user = User::all()->where('email', $email)->first(); // need to verify email_verify_at not null
        return $user;
    }

    public function updateVerifyMobile(array $data)
    {
        $user = User::where('mobile', $data['mobile'])->update(['isVerifiyMobile' => true]);

        return $user;
    }

    public function updateUser(array $data, $user_id)
    {
        $user = User::where('id', $user_id)->update($data);
        return $user;
    }
}
