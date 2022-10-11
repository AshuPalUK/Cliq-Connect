<?php

namespace App\Repositories;

use App\Models\{
    Interest,
    UserInterest
};

class InterestRepository
{
    public $interest;

    public function __construct(Interest $interest)
    {
        $this->interest = $interest;
    }

    public function interests($filter)
    {
        $query = $this->interest;
        if (!empty($filter)) {
            foreach ($filter as $key => $type) {
                $query = $query->orWhere('type', $type);
            }
        }

        return $query->get();
    }

    public function saveUserInterest($interests, $user_id)
    {
        foreach ($interests as $key => $interest) {
            $check = UserInterest::where(['user_id' => $user_id, 'interest_id' => $interest['id']])->first();

            if (!$check) {
                UserInterest::create([
                    'user_id' => $user_id,
                    'interest_id' => $interest['id']
                ]);
            }
        }

        return true;
    }
}
