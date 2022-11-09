<?php

namespace App\Repositories;

use App\Models\{
    Question,
    User
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MatchRepository
{
    public function viewMatches()
    {
        $user_id = Auth::user()->id;
        $user = User::where('id', $user_id)->with('userInterest', 'preference')->first();
        $genderQuestionId = Question::where('title', 'Gender')->first()->id;
        $userInterestIds = $user->userInterest->pluck('interest_id')->toArray();
        $showMorePeople = $user->preference->show_more;
        $in = '(' . implode(',', $userInterestIds) . ')';

        $distanceRaw = DB::raw('( 111.045 * acos( cos( radians(' . $user->preference->current_lat . ') ) 
                * cos( radians( user_preferences.current_lat ) ) 
                * cos( radians( user_preferences.current_long ) 
                - radians(' . $user->preference->current_long  . ') ) 
                + sin( radians(' . $user->preference->current_lat  . ') ) 
                * sin( radians( user_preferences.current_lat ) ) ) )');

        $interestRaw = DB::raw("(select COUNT(user_interests.interest_id) from user_interests where interest_id IN $in AND user_interests.user_id=users.id GROUP BY users.id)");

        // $connectionRaw = DB::raw("(select COUNT(user_connections.id) from user_connections where from_user_id = $user_id AND to_user_id=users.id LIMIT 1)");

        $query = User::selectRaw("users.*, uc1.status as ucStatus1, uc2.status as ucStatus2, {$distanceRaw} AS distance, {$interestRaw} AS interests")
            ->with('userInterest.interest', 'preference', 'answers.question')
            ->leftjoin('user_preferences', 'user_preferences.user_id', 'users.id')
            ->leftjoin('answers', 'answers.user_id', 'users.id')
            ->leftjoin('question_options', 'question_options.id', 'answers.answer_id')
            ->leftjoin('user_connections as uc1', function ($join) use ($user_id) {
                $join->on('uc1.to_user_id', '=', 'users.id');
                $join->on('uc1.from_user_id', DB::raw($user_id));
            })
            ->leftjoin('user_connections as uc2', function ($join) use ($user_id) {
                $join->on('uc2.from_user_id', '=', 'users.id');
                $join->on('uc2.to_user_id', DB::raw($user_id));
            })
            ->where('answers.question_id', $genderQuestionId)
            ->where('question_options.title', $user->preference->interested_in)
            ->where('user_preferences.mode', $user->preference->mode)
            ->whereBetween('age', [$user->preference->min_age, $user->preference->max_age]);

        if (!$showMorePeople) {
            $query = $query->havingRaw('distance <= ' . $user->preference->distance);
        }

        if ($user->preference->mode == 'dating') {
            $query = $query->havingRaw('interests >= 1');
        }

        $query = $query->get();
        return $query;
    }
}
