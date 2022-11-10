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
        $connections = UserConnection::with('fromUser', 'toUser')->where(
            function ($query) use ($user_id) {
                $query->where(['from_user_id' => $user_id, 'status' => 'connect']);
            }
        )->orWhere(
            function ($q) use ($user_id) {
                $q->where(['to_user_id' => $user_id, 'status' => 'connect']);
            }
        )->get();

        return $connections;
    }

    public function disconnectRequest($request)
    {
        $authUserId = Auth::user()->id;
        $connectionId = $request->user_id;

        $check = UserConnection::where(
            function ($query) use ($authUserId, $connectionId) {
                $query->where(['from_user_id' => $authUserId, 'to_user_id' => $connectionId]);
            }
        )->orWhere(
            function ($q) use ($authUserId, $connectionId) {
                $q->where(['from_user_id' => $connectionId, 'to_user_id' => $authUserId]);
            }
        )->first();

        if ($check) {
            $check->status = "disconnect";
            $check->disconnected_from = $authUserId;
            $check->disconnected_at = Carbon::now();
            $check->save();

            $response = $check;
        }

        return $response;
    }
}
