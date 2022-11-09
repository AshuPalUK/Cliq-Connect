<?php

namespace App\Repositories;

use App\Http\Resources\AvatarResource;
use App\Models\{
    User,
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

    public function connections()
    {
        $user_id = Auth::user()->id;
        $response = [];

        $connections = UserConnection::where(
            function ($query) use ($user_id) {
                $query->where(['from_user_id' => $user_id, 'status' => 'connect']);
            }
        )->orWhere(
            function ($q) use ($user_id) {
                $q->where(['to_user_id' => $user_id, 'status' => 'connect']);
            }
        )->get();

        foreach ($connections as $connection) {
            $connection_id = $connection->from_user_id == $user_id ? $connection->to_user_id : $connection->from_user_id;
            $user = User::where('id', $connection_id)->first();

            $data = [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'connection_since' => $connection->accepted_at,
                'avatar' => AvatarResource::collection($user->getMedia('avatar')),
            ];

            $response[] = $data;
        }

        return $response;
    }
}
