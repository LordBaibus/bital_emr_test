<?php

namespace App\Http\Requests\Users;

use Illuminate\Contracts\Validation\Validator as ValidationValidator;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\Role;


class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        dd($this->permission);
        if($this->method() === 'POST') {
            return [
                'name' => 'required|string|max:255|unique:roles',
                'description' => 'required|string|max:255',
                'permission' => 'nullable'
            ];
        } else if($this->method() === 'PUT') {
            return [
                'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($this->role->id)],
                'description' => 'required|string|max:255',
                'permission' => 'nullable'
            ];
        }
    }

    public function prepareForValidation()
    {
        $this->merge([
            'permission' => json_decode($this->permission)
        ]);
    }

    protected function failedValidation(ValidationValidator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using post method'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->role->id
            );
        }
    }

}
