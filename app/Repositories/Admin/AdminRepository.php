<?php

namespace App\Repositories\Admin;

use App\Models\{
    User
};
use Illuminate\Support\Facades\Auth;

class AdminRepository
{
    public function changePassword($request)
    {
        User::find(Auth::user()->id)->update(['password' =>  $request->new_password]);
        return true;
    }
}
