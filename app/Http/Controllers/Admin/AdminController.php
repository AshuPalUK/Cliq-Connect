<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminChangePasswordRequest;
use App\Http\Requests\AdminProfileRequest;
use Illuminate\Support\Facades\Session;
use App\Repositories\Admin\AdminRepository;
use Exception;

class AdminController extends Controller
{
    public function __construct(AdminRepository $adminRepository)
    {
        $this->adminRepository = $adminRepository;
    }

    public function index()
    {
        return view('admin.home');
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function changePassword()
    {
        return view('admin.changePassword');
    }

    public function changePasswordStore(AdminChangePasswordRequest $request)
    {
        try {
            $this->adminRepository->changePassword($request);

            Session::flash('message', 'Password updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->back();
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }

    public function profileEdit()
    {
        return view('admin.profileEdit');
    }

    public function profileUpdate(AdminProfileRequest $request)
    {
        try {
            $this->adminRepository->profileUpdate($request->all());

            Session::flash('message', 'Profile updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('admin.profile');
        } catch (Exception $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect()->back();
        }
    }
}
