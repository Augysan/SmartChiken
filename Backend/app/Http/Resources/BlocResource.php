<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlocResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_bloc'        => $this->id_bloc,
            'label_bloc'     => $this->label_bloc,
            'nombre_produits'=> $this->whenCounted('produits'),
            'vaccins'        => VaccinResource::collection($this->whenLoaded('vaccins')),
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}
