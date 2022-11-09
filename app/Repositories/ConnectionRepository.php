<?php

namespace App\Repositories;

use App\Models\{
    UserConnection,
    UserPreference,
};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ConnectionRepository
{
    public function connectRequest($data)
    {
        $check = UserConnection::where(
            function ($query) use ($data) {
                $query->where(['from_user_id' => $data['from_user_id'], 'to_user_id' => $data['to_user_id']]);
            }
        )->orWhere(
            function ($q) use ($data) {
                $q->where(['from_user_id' => $data['to_user_id'], 'to_user_id' => $data['from_user_id']]);
            }
        )->first();

        $userPreferenceId = UserPreference::where('user_id', $data['from_user_id'])->first()->id;

        if (!$check) {
            $response = UserConnection::create([
                'from_user_id' => $data['from_user_id'],
                'to_user_id' => $data['to_user_id'],
                'status' => "pending",
                'user_prefercne_id' => $userPreferenceId
            ]);
        } else {
            $check->status = "connect";
            $check->accepted_at = Carbon::now();
            $check->save();

            $response = $check;
        }

        return $response;
    }
}
