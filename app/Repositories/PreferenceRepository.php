<?php

namespace App\Repositories;

use App\Models\{
    UserPreference
};
use Illuminate\Support\Facades\Auth;

class PreferenceRepository
{
    public function userPreferences()
    {
        $user_id = Auth::user()->id;
        $query = UserPreference::where('user_id', $user_id)->first();
        return $query;
    }

    public function saveCliqMode($request)
    {
        $check = UserPreference::where('user_id', $request['user_id'])->first();

        if (!$check) {
            UserPreference::create([
                'user_id' => $request['user_id'],
                'mode' => $request['mode'],
                'min_age' => $request['min_age'],
                'max_age' => $request['max_age'],
                'distance' => $request['distance'],
                'interested_in' => $request['interested_in'],
                'show_more_people' => $request['show_more_people']
            ]);
        } else {
            $check->mode = $request['mode'];
            $check->min_age = $request['min_age'];
            $check->max_age = $request['max_age'];
            $check->distance = $request['distance'];
            $check->interested_in = $request['interested_in'];
            $check->show_more_people = $request['show_more_people'];
            $check->save();
        }

        return true;
    }

    public function saveLocation($request)
    {
        $check = UserPreference::where('user_id', $request['user_id'])->first();

        if (!$check) {
            UserPreference::create([
                'user_id' => $request['user_id'],
                'current_lat' => $request['current_lat'],
                'current_long' => $request['current_long']
            ]);
        } else {
            $check->current_lat = $request['current_lat'];
            $check->current_long = $request['current_long'];
            $check->save();
        }

        return true;
    }
}
