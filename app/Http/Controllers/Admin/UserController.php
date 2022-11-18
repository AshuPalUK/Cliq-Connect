<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateUserRequest;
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
            $users = $this->userRepository->allUsers();
            $userStatus = User::USER_STATUS;
            return view('admin.users', compact('users', 'userStatus'));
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
            return view('admin.userView', compact('user', 'userStatus'));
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

            Session::flash('message', 'User deleted successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('admin.users.index');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }
}
