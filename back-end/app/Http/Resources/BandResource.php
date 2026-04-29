<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BandResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'urlimg' => $this->urlimg,
            'created_at' => $this->created_at,
        ];
    }
}

?>