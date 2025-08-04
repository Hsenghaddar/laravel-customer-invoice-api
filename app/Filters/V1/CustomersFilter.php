<?php
namespace App\Filters\V1;
use App\Filters\ApiFilter;
use Illuminate\Http\Request;

class CustomersFilter extends ApiFilter{//extending a class is like copying everything from the parent class into the child class automatically,
    //protected means this property can only be accessed inside this class  
    protected $allowedPars=[//allowed fields to filter based on and allowed operators for each field for example a we cannot filter a city using greater than
        "id"=>["eq","gt","lt"],
        "name"=>["eq"],
        "type"=>["eq"],
        "email"=>["eq"],
        "address"=>["eq"],
        "city"=>["eq"],
        "state"=>["eq"],
        "postalCode"=>["eq","gt","lt"]
    ];//In URLs or API requests, it's more readable and safe to use gt lt ... than raw symbols > <

    protected $columnMap=[//to translate the fields into the actual column name in the database 
        //If the request says:postalCode[gt]=1000 it gets translated to:->where('postal_code', '>', 1000)
        "postalCode"=>"postal_code"
    ];
    protected $operatorMap=[//This maps friendly operator keywords (used in request queries) to actual SQL operators to that sql understands the query
        "eq"=>"=",
        "lt"=>"<",
        "lte"=>"<=",
        "gt"=>">",
        "gte"=>">="
    ];
    
}