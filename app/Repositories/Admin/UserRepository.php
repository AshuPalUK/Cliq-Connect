<?php

namespace App\Repositories\Admin;

use App\Models\{
    User
};
use Carbon\Carbon;

class UserRepository
{
    public function allUsers()
    {
        $users = User::doesntHave('roles')->orderBy('id', 'DESC')->paginate(5);
        return $users;
    }

    public function findUserById($id)
    {
        $user = User::find($id);
        return $user;
    }

    public function updateUser($input, $id)
    {
        $years = Carbon::parse($input['birthdate'])->age;
        $input['age'] = $years;

        $user = User::find($id);
        $user->update($input);
        return $user;
    }

    public function deleteUser($id)
    {
        User::where('id', $id)->delete();
        return true;
    }
}
