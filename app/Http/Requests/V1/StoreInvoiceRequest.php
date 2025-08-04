<?php

namespace App\Http\Requests\V1;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user=$this->user();
        return $user!=null && $user->tokenCan("create");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customerId' => ['required',"integer"],
            'amount' => ['required', 'numeric'],
            'status' => ['required', Rule::in(["billed","paid","void"])],
            'billedDate' => ['required',"date_format:Y-m-d H:i:s"],
            'paidDate' => ["required_if:status,paid",'date_format:Y-m-d H:i:s',"nullable",function ($attribute, $value, $fail){
                if($this->status!="paid" && !is_null($value)){
                    $fail('The paid date must be null unless the status is paid.');
                }
            }],
        ];
    }
    public function prepareForValidation(){
        $this->merge([
            "customer_id"=>$this->customerId,
            "billed_date"=>$this->billedDate,
            "paid_date"=>$this->paidDate
        ]);
    }
}
