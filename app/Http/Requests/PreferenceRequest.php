<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreferenceRequest extends FormRequest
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
        return [
            'mode' => 'required',
            'ageRange' => 'required',
            'distance' => 'required|numeric|max:100',
            'current_lat' => 'required',
            'current_long' => 'required',
            'interested_in' => 'required',
            'show_more' => 'required'
        ];
    }
}
