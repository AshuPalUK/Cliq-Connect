<?php

namespace App\Repositories;

use App\Models\{
    UserPreference,
    User
};
use Illuminate\Support\Facades\Auth;

class MatchRepository
{
    public $userPreference;

    public function __construct(UserPreference $userPreference)
    {
        $this->userPreference = $userPreference;
    }

    public function viewMatches($user_id)
    {
        $user = User::where('id', $user_id)->with('interest', 'preference')->first();

        $matchingUser = User::where('gender', $user->preference->interested_in)
            ->whereBetween('age', [$user->preference->min_age, $user->preference->max_age])
            ->with('preference', function ($query) use ($user) {
                $query->where('mode', $user->preference->mode);
            })
            ->get();

        return $matchingUser;

        if ($user->preference->mode == 'friendship') {
            //
        } else {
            //
        }
    }
}
