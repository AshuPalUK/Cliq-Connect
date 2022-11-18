<?php

namespace App\Repositories\Admin;

use App\Models\{
    User
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminRepository
{
    public function changePassword($request)
    {
        User::find(Auth::user()->id)->update(['password' => Hash::make($request->new_password)]);
        return true;
    }

    public function profileUpdate($request)
    {
        User::find(Auth::user()->id)->update($request);
        return true;
    }
}
