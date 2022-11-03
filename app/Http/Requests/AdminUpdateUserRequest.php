<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class AdminUpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $date = Carbon::now();
        $before = $date->subYears(18)->format('Y-m-d');

        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->route('user'),
            'birthdate' => 'required|date|before:' . $before,
            'mobile' => 'required|unique:users,mobile,' . $this->route('user'),
            'ndis_number' => 'required|min:9|regex:/\b([4-5]\d{8})\b/u|unique:users,ndis_number,' . $this->route('user'),
            'status' => 'required'
        ];
    }
}
