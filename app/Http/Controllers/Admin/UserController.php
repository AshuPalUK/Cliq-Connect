<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateUserRequest;
use App\Models\QuestionOption;
use App\Models\ReportUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Repositories\Admin\UserRepository;
use Exception;
use App\Models\User;
use Carbon\Carbon;

class UserController extends Controller
{
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.users');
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
            $user = $this->userRepository->findUserById($id);
            $userStatus = User::USER_STATUS;
            $answer_id = count($user->answers) > 0 ? $user->answers[0]->answer_id : null;
            $userGender = $answer_id != null ? QuestionOption::where('id', $answer_id)->first()->title : null;

            return view('admin.userView', compact('user', 'userStatus', 'userGender'));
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
            $user = $this->userRepository->findUserById($id);
            $statusList = [
                User::TRAIL_STATUS => User::USER_STATUS[User::TRAIL_STATUS],
                User::SUSPENDED_STATUS => User::USER_STATUS[User::SUSPENDED_STATUS],
                User::BLOCKED_STATUS => User::USER_STATUS[User::BLOCKED_STATUS],
                User::ON_HOLD_STATUS => User::USER_STATUS[User::ON_HOLD_STATUS],
                User::ACTIVE_STATUS => User::USER_STATUS[User::ACTIVE_STATUS],
            ];

            return view('admin.userEdit', compact('user', 'statusList'));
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
    public function update(AdminUpdateUserRequest $request, $id)
    {
        try {
            $input = $request->all();
            $input['birthdate'] = Carbon::createFromFormat('m/d/Y', $input['birthdate'])->format('Y-m-d');

            $this->userRepository->updateUser($input, $id);

            Session::flash('message', 'User updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('admin.users.index');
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
            $this->userRepository->deleteUser($id);
            return true;
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
    }

    public function getAllUsers(Request $request)
    {
        $userStatus = User::USER_STATUS;

        $columns = array(
            0 => 'id',
            1 => 'first_name',
            2 => 'email',
            3 => 'status',
            4 => 'created_at',
            5 => 'id',
        );

        $totalData = User::doesntHave('roles')->orderBy('id', 'DESC')->count();
        $totalFiltered = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            $users = User::doesntHave('roles')->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $status_search = preg_grep("/^$search/i", User::USER_STATUS);
            $user_status_key = array_key_first($status_search);

            $users =  User::doesntHave('roles')
                ->where('id', 'LIKE', "%{$search}%")
                ->orWhere('first_name', 'LIKE', "%{$search}%")
                ->orWhere('last_name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->orWhere('status', $user_status_key)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = User::doesntHave('roles')
                ->where('id', 'LIKE', "%{$search}%")
                ->orWhere('first_name', 'LIKE', "%{$search}%")
                ->orWhere('last_name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->orWhere('status', $user_status_key)
                ->count();
        }

        $data = array();
        if (!empty($users)) {
            foreach ($users as $user) {
                $show =  route('admin.users.show', $user->id);
                $edit =  route('admin.users.edit', $user->id);

                $nestedData['id'] = $user->id;
                $nestedData['name'] = "<span class='userNameTd'> {$user->first_name} {$user->last_name} </span>";
                $nestedData['email'] = $user->email;
                $nestedData['status'] = $user->status != null ? $userStatus[$user->status] : "--";
                $nestedData['created_at'] = $user->created_at->format('d-m-Y');
                $nestedData['options'] = "&emsp;<a class='btn btn-info' href='{$show}'>View</a>
                          &emsp;<a class='btn btn-primary' href='{$edit}'>Edit</a> &emsp;<button type='button' class='btn btn-danger' onclick='deleteUser({$user->id})'>Delete</button>";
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

    public function reportUsers()
    {
        try {
            return view('admin.reportUsers');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    public function getReportUsers(Request $request)
    {
        $columns = array(
            0 => 'id',
            1 => 'user_id',
            2 => 'to_user_id',
            3 => 'file',
            4 => 'type',
            5 => 'reason',
            6 => 'channel_url',
            7 => 'objectional_type',
            8 => 'created_at',
            9 => 'id',
        );

        $totalData = ReportUser::orderBy('id', 'DESC')->count();
        $totalFiltered = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            $users = ReportUser::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $objectional_search = preg_grep("/^$search/i", ReportUser::REPORT_TYPE);
            $objectional_search_id = array_key_first($objectional_search);

            $users =  ReportUser::with(['fromUser', 'toUser'])
                ->where('id', 'LIKE', "%{$search}%")
                ->orWhere('type', 'LIKE', "%{$search}%")
                ->orWhere('reason', 'LIKE', "%{$search}%")
                ->orWhere('channel_url', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->orWhere('objectional_type', $objectional_search_id)
                ->orWhereHas('fromUser', function ($query) use ($search) {
                    $query->where('first_name', 'LIKE', "%{$search}%");
                    $query->orWhere('last_name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('toUser', function ($query) use ($search) {
                    $query->where('first_name', 'LIKE', "%{$search}%");
                    $query->orWhere('last_name', 'LIKE', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = ReportUser::with(['fromUser', 'toUser'])
                ->where('id', 'LIKE', "%{$search}%")
                ->orWhere('type', 'LIKE', "%{$search}%")
                ->orWhere('reason', 'LIKE', "%{$search}%")
                ->orWhere('channel_url', 'LIKE', "%{$search}%")
                ->orWhere('created_at', 'LIKE', "%{$search}%")
                ->orWhere('objectional_type', $objectional_search_id)
                ->orWhereHas('fromUser', function ($query) use ($search) {
                    $query->where('first_name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('toUser', function ($query) use ($search) {
                    $query->where('first_name', 'LIKE', "%{$search}%");
                    $query->orWhere('last_name', 'LIKE', "%{$search}%");
                })
                ->count();
        }

        $data = array();
        if (!empty($users)) {
            foreach ($users as $user) {
                $edit =  route('admin.users.edit', $user->to_user_id);

                $nestedData['id'] = $user->id;
                $nestedData['fromUser'] = $user->fromUser ? $user->fromUser->first_name . " " . $user->fromUser->last_name : "--";
                $nestedData['toUser'] = $user->toUser ? $user->toUser->first_name . " " . $user->toUser->last_name : "--";
                $nestedData['file'] = $user->file_type == 'audio' ? "<div class='file'> " . $user->file . "</div>" : "<img src='{$user->file}' />";
                $nestedData['type'] = $user->type;
                $nestedData['reason'] = $user->reason;
                $nestedData['channelUrl'] = $user->channel_url;
                $nestedData['objectionalType'] = ReportUser::REPORT_TYPE[$user->objectional_type];
                $nestedData['created_at'] = $user->created_at->format('d-m-Y');
                $nestedData['options'] = "&emsp;<a class='btn btn-primary' href='{$edit}'>Edit</a> &emsp;<button type='button' class='btn btn-danger' onclick='deleteUser({$user->to_user_id})'>Delete</button>";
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

    public function deleteReportUser(Request $request)
    {
        try {
            $this->userRepository->deleteReportUser($request->id);
            return true;
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
    }
}
