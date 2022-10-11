<?php

namespace App\Repositories;

use App\Models\User;
use App\Traits\ResponseAPI;
use App\Interfaces\UserInterface;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    // Use ResponseAPI Trait in this repository
    use ResponseAPI;

    public function getAllUsers()
    {
        try {
            $users = User::all();
            return $this->success("Get all users", $users);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), $e->getCode());
        }
    }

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
        return $user;
    }

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();
        if (!$user || !$token = Auth::attempt($data)) {
            return $user;
        }
    }

    public function deleteUser($id)
    {

        DB::beginTransaction();
        try {
            $user = User::find($id);

            // Check the user
            if (!$user) return $this->error("No user with ID $id", 404);

            // Delete the user
            $user->delete();

            DB::commit();
            return $this->success("User deleted", $user);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage(), $e->getCode());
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
