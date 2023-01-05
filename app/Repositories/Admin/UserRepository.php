<?php

namespace App\Repositories\Admin;

use App\Models\{
    Question,
    User
};
use Carbon\Carbon;

class UserRepository
{
    public function allUsers()
    {
        $users = User::doesntHave('roles')->orderBy('id', 'DESC')->get();
        return $users;
    }

    public function findUserById($id)
    {
        $genderQuestionId = Question::where('title', 'Gender')->first()->id;
        $user = User::with(['answers' => function ($q) use ($genderQuestionId) {
            $q->where('question_id', $genderQuestionId);
        }])->find($id);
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
        $user = User::find($id);
        $user->delete();
        return true;
    }

    public function deleteReportUser($id)
    {
        $user = User::withTrashed()->find($id);
        $user->forcedelete();
        return true;
    }
}
