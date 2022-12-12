<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateUserRequest;
use App\Models\QuestionOption;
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
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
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
}
