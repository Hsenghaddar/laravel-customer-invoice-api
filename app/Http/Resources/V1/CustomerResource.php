<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //Format the JSON output of your models in a clean, controlled, and consistent way.
        //you can return only the fields you want, rename them, format dates, etc.
        return [
            "id"=>$this->id,
            "name"=>$this->name,
            "type"=>$this->type,
            "email"=>$this->email,
            "address"=>$this->address,
            "city"=>$this->city,
            "state"=>$this->state,
            "postalCode"=>$this->postal_code,
            "invoices"=>InvoiceResource::collection($this->whenLoaded('invoices')),//Return a collection of invoices only if they’ve been loaded using with('invoices').
        ];
    }
}
