<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Repositories\Admin\SubscriptionRepository;
use App\Http\Requests\SubscriptionAddUpdatePlanRequest;
use Validator;

class SubscriptionPlanController extends Controller
{

    public function __construct(SubscriptionRepository $subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.subscriptionPlans');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {

            $planList = $this->getPlanList();
            return view('admin.subscriptionPlanCreate', compact('planList'));
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    public function getPlanList()
    {
        $planList = [
            SubscriptionPlan::MONTHLY_STATUS => SubscriptionPlan::PLAN_STATUS[SubscriptionPlan::MONTHLY_STATUS],
            SubscriptionPlan::HALF_YEARLY_STATUS => SubscriptionPlan::PLAN_STATUS[SubscriptionPlan::HALF_YEARLY_STATUS],
            SubscriptionPlan::YEARLY_STATUS => SubscriptionPlan::PLAN_STATUS[SubscriptionPlan::YEARLY_STATUS],
        ];
        return $planList;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SubscriptionAddUpdatePlanRequest $request)
    {
        try {
            $input = $request->all();

            $this->subscriptionRepository->addSubscriptionPlan($input);

            Session::flash('message', 'Subscription plan updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('admin.subscriptionPlans.index');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $planStatus = SubscriptionPlan::PLAN_STATUS;
            $subscriptionPlan = $this->subscriptionRepository->findSubscriptionPlanById($id);
            return view('admin.subscriptionPlanView', compact('subscriptionPlan', 'planStatus'));
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $planList = $this->getPlanList();
            $subscriptionPlan = $this->subscriptionRepository->findSubscriptionPlanById($id);
            return view('admin.subscriptionPlanEdit', compact('subscriptionPlan', 'planList'));
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SubscriptionAddUpdatePlanRequest $request, $id)
    {
        try {
            $input = $request->all();

            $this->subscriptionRepository->updateSubscriptionPlan($input, $id);

            Session::flash('message', 'Subscription plan updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('admin.subscriptionPlans.index');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $this->subscriptionRepository->deleteSubscriptionPlan($id);
            return true;
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
    }

    public function getAllSubscriptionPlans(Request $request)
    {

        $columns = array(
            0 => 'id',
            1 => 'plan_name',
            2 => 'plan_type',
            3 => 'amount',
            4 => 'created_at',
            5 => 'id',
        );

        $planStatus = SubscriptionPlan::PLAN_STATUS;

        $totalData = SubscriptionPlan::orderBy('id', 'DESC')->count();
        $totalFiltered = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            $subscriptionPlans = SubscriptionPlan::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');

            $status_search = preg_grep("/^$search/i", $planStatus);
            $plan_status_key = array_key_first($status_search);

            $subscriptionPlans =  SubscriptionPlan::where('id', 'LIKE', "%{$search}%")
                ->orWhere('plan_name', 'LIKE', "%{$search}%")
                ->orWhere('plan_type', $plan_status_key)
                ->orWhere('amount', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = SubscriptionPlan::where('id', 'LIKE', "%{$search}%")
                ->orWhere('plan_name', 'LIKE', "%{$search}%")
                ->orWhere('plan_type', $plan_status_key)
                ->orWhere('amount', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->count();
        }
        $data = array();
        if (!empty($subscriptionPlans)) {
            foreach ($subscriptionPlans as $subscriptionPlan) {
                $show =  route('admin.subscriptionPlans.show', $subscriptionPlan->id);
                $edit =  route('admin.subscriptionPlans.edit', $subscriptionPlan->id);

                $nestedData['id'] = $subscriptionPlan->id;
                $nestedData['plan_name'] = "<span class='subscriptionPlanNameTd'> {$subscriptionPlan->plan_name} </span>";
                $nestedData['plan_type'] = $subscriptionPlan->plan_type != null ? $planStatus[$subscriptionPlan->plan_type] : "N/A";
                $nestedData['amount'] = $subscriptionPlan->amount;
                $nestedData['created_at'] = $subscriptionPlan->created_at->format('d-m-Y');
                $nestedData['options'] = "&emsp;<a class='btn btn-info' href='{$show}'>View</a>
                          &emsp;<a class='btn btn-primary' href='{$edit}'>Edit</a> &emsp;<button type='button' class='btn btn-danger' onclick='deleteSubscriptionPlan({$subscriptionPlan->id})'>Delete</button>";
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }
}
