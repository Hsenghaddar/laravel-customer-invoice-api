<?php

namespace App\Filters;
use Illuminate\Http\Request;

class ApiFilter
{ //base filter class

    protected $allowedPars = [];
    protected $columnMap = [];
    protected $operatorMap = [];

    public function transform(Request $request){//the function to transform the request query string into an array we can put in the where where sql understands
        $eloQuery=[];//array of arrays containing the filteration queries
        foreach($this->allowedPars as $parm =>$operators){//$parm refers to the key and $operator to the value
                $query=$request->query($parm);//it gets the specific query the user is filtring on for ex: ["gt" => 1000] which is found in the url like this /customers?postalCode[gt]=1000
                if(!isset($query)){
                    continue;
                }
                $column=$this->columnMap[$parm] ?? $parm;//we give him the key which is parm and take the value which is the actual name in the database, if the key is not in the array than its the same as in the database so we take it as it is
                foreach($operators as $operator){
                    if(isset($query[$operator])){//loop on each of the parm opeartors and see if the operator found in the query is allowed for this specific parm
                        $eloQuery[]=[$column,$this->operatorMap[$operator],$query[$operator]];//add an array to the $eloquery array 
                    }
                }
        }
        return $eloQuery;
    }
}
