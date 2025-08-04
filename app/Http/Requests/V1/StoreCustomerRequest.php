<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest //this class contains all the request data sent from the frontend because its an extended version of Laravel’s Request class.
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user=$this->user();
        return $user !=null && $user->tokenCan("create");//check if there is a user then check if he can create
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, 
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'type' => ['required', Rule::in(['I', 'B', 'i', 'b'])],//ensure that a given field’s value is one of a specific set of allowed values.
            'email' => ['required', 'email'],
            'address' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'postalCode' => ['required'],
            //merge add postal_code here also which will be used in the ::create

        ];
    }
    protected function prepareForValidation()
    {
        $this->merge([
            "postal_code"=>$this->postalCode//we add postal_code to the request data and have it take the same value of postalCode so we can use to create 
        ]);
    }
}
