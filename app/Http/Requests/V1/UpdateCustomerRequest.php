<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user=$this->user();
        return $user !=null && $user->tokenCan("update");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $method = $this->method();
        if ($method == "PUT") {
            return [ //since the put request requires us to include all the properties so we have to include the rules
                'name' => ['required'],
                'type' => ['required', Rule::in(['I', 'B', 'i', 'b'])],
                'email' => ['required', 'email'],
                'address' => ['required'],
                'city' => ['required'],
                'state' => ['required'],
                'postalCode' => ['required'],
            ];
        } else {
            return [ //sometimes → Only validate this field if it is present in the request data so if a field is missing it will ignore
                'name' => ["sometimes", 'required'], //required → If it is present, it must not be empty (must have a value).
                'type' => ["sometimes", 'required', Rule::in(['I', 'B', 'i', 'b'])],
                'email' => ["sometimes", 'required', 'email'],
                'address' => ["sometimes", 'required'],
                'city' => ["sometimes", 'required'],
                'state' => ["sometimes", 'required'],
                'postalCode' => ["sometimes", 'required'],
            ];
        }
    }
    protected function prepareForValidation()
    {
        if ($this->postalCode) {
            $this->merge([
                "postal_code" => $this->postalCode //we add postal_code to the request data and have it take the same value of postalCode so we can use to create 
            ]);
        }
    }
}
