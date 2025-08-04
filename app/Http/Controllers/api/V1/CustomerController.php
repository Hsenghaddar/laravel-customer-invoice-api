<?php

namespace App\Http\Controllers\api\V1;

use App\Models\Customer;
use App\Http\Requests\V1\StoreCustomerRequest;
use App\Http\Requests\V1\UpdateCustomerRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CustomerCollection;
use App\Http\Resources\V1\CustomerResource;
use App\Filters\V1\CustomersFilter;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) //the request contains the query we want to filter on
    {
        $filter = new CustomersFilter();
        $queryItems = $filter->transform($request); //gives us an array in the form [["column","operator","value"]] where we can pass it to where method to filter
        $includeInvoices = $request->query("includeInvoices");

        if (count($queryItems) == 0) { //if the query is empty array meaning we dont have any filteration
            if ($includeInvoices) {//check if the includeInvoices is found in the paramets and if its true 
                return new CustomerCollection(Customer::with("invoices")->get());//returns all customers with their invoices
            }
            return new CustomerCollection(Customer::all());
        } else {
            if ($includeInvoices) {
                return new CustomerCollection(Customer::where($queryItems)->with("invoices")->get());
            }
            return new CustomerCollection(Customer::where($queryItems)->get());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request)//api/v1/customers {{ post }}
    {
        return new CustomerResource(Customer::create($request->all()));//return the newly created customer
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer,Request $request)
    {
        if($request->query("includeInvoices")){
            return new CustomerResource($customer->loadMissing("invoices"));//loads the invoices of a model instances($customer)
        }
        return new CustomerResource($customer);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)//api/v1/customers/{customer }
    {
        $customer->update($request->all());
        return new CustomerResource($customer);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
    }
}
