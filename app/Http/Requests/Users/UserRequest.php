<?php

namespace App\Http\Requests\Users;


use Illuminate\Contracts\Validation\Validator as NewUserValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //dd($this);
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if($this->method() === 'POST') {
            return [
                'username' => 'required|string|unique:users',
                'role_id' => 'required',
                'email' => 'required|string|email|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'first_name' => 'required|string',
                'middle_name' => 'nullable|string',
                'last_name' => 'required|string',
                'address' => 'nullable|string',
                'telephone' => 'nullable|string',
                'mobile' => 'required|string',
                'avatar' => ['nullable', File::image()->max(16 * 1024)]
            ];
        } else if($this->method() === 'PUT') {
            return [
                'username' => ['required', 'string', Rule::unique('users')->ignore($this->user->id)],
                'role_id' => 'required',
                'email' => ['required', 'string', 'email', Rule::unique('users')->ignore($this->user->id)],
                'password' => 'required|string|min:8|confirmed',
                'first_name' => 'required|string',
                'middle_name' => 'nullable|string',
                'last_name' => 'required|string',
                'address' => 'nullable|string',
                'telephone' => 'nullable|string',
                'mobile' => 'required|string',
                'avatar' => ['nullable', File::image()->max(16 * 1024)]
            ];
        }
    }


    protected function failedValidation(NewUserValidator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using post method'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->user->id
            );
        }
    }

    // public function messages(): array
    // {
    //     return [
    //         'role_id.required' => 'Type of user field is required'
    //     ];
    // }
}
