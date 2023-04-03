<?php

namespace App\Repositories\Admin;

use App\Models\{
    User,
    SubscriptionPlan,
    UserSubscription
};
use Carbon\Carbon;

class SubscriptionRepository
{

    public function addSubscriptionPlan($input)
    {
        $subscriptionPlan = SubscriptionPlan::create($input);
        return $subscriptionPlan;
    }

    public function findSubscriptionPlanById($id)
    {

        $subscriptionPlan = SubscriptionPlan::find($id);
        return $subscriptionPlan;
    }

    public function updateSubscriptionPlan($input, $id)
    {
        $subscriptionPlan = SubscriptionPlan::find($id);
        $subscriptionPlan->update($input);
        return $subscriptionPlan;
    }

    public function deleteSubscriptionPlan($id)
    {
        $subscriptionPlan = SubscriptionPlan::find($id);
        $subscriptionPlan->delete();
        return true;
    }
}
