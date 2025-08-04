<?php

namespace App\Http\Requests\V1;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user != null && $user->tokenCan("update");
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
            return [
                'customerId' => ['required', "integer"],
                'amount' => ['required', 'numeric'],
                'status' => ['required', Rule::in(["billed", "paid", "void"])],
                'billedDate' => ['required', "date_format:Y-m-d H:i:s"],
                'paidDate' => ["required_if:status,paid", 'date_format:Y-m-d H:i:s', "nullable", function ($attribute, $value, $fail){
                    if ($this->status != "paid" && !is_null($value) ) {
                        $fail('The paid date must be null unless the status is paid.');
                    }
                }],
            ];
        } else {
            return [
                'customerId' => ["sometimes", 'required', "integer"],
                'amount' => ["sometimes", 'required', 'numeric'],
                'status' => ["sometimes", 'required', Rule::in(["billed", "paid", "void"])],
                'billedDate' => ["sometimes", 'required', "date_format:Y-m-d H:i:s"],
                'paidDate' => ["required_if:status,paid", 'date_format:Y-m-d H:i:s', "nullable", function ($attribute, $value, $fail){
                    if ($this->status != "paid" && !is_null($value)) {
                        $fail('The paid date must be null unless the status is paid.');
                    }
                }],
            ];
        }
    }
    public function prepareForValidation()
    {
        $method = $this->method();
        if ($method == "PUT") {
            $this->merge([
                "paid_date" => $this->paidDate,
                "customer_id" => $this->customerId,
                "billed_date" => $this->billedDate
            ]);
        } else {
            $this->has("paidDate") ? $this->merge(["paid_date" => $this->paidDate]) : "";
            $this->has("customerId") ? $this->merge(["customer_id" => $this->customerId]) : "";
            $this->has("billedDate") ? $this->merge(["billed_date" => $this->billedDate]) : "";
        }
    }
}
