<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MatchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "email" => $this->email,
            "mobile" => $this->mobile,
            "birthdate" => $this->birthdate,
            "ndis_number" => $this->ndis_number,
            "age" => $this->age,
            "distance" => round($this->distance, 2),
            "matchedInterest" => $this->interests,
            "cliQmode" => $this->cliQmode
        ];
    }
}
