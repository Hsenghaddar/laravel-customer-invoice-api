<?php
namespace App\Filters\V1;
use App\Filters\ApiFilter;
use Illuminate\Http\Request;

class InvoicesFilter extends ApiFilter{//we can access the transform method from the base filter
    protected $allowedPars=[
        "id"=>["eq","gt","lt","gte","lte"],
        "customerId"=>["eq","gt","lt","gte","lte"],
        "amount"=>["eq","gt","lt","gte","lte"],
        "status"=>["eq","ne"],
        "billedDate"=>["eq","gt","lt","gte","lte"],
        "paidDate"=>["eq","gt","lt","gte","lte"],
    ];

    protected $columnMap=[
        "customerId"=>"customer_id",
        "billedDate"=>"billed_date",
        "paidDate"=>"paid_date"
    ];
    protected $operatorMap=[
        "eq"=>"=",
        "lt"=>"<",
        "lte"=>"<=",
        "gt"=>">",
        "gte"=>">=",
        "ne"=>"!="
    ];
}