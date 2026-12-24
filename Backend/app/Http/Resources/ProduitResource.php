<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_produit'          => $this->id_produit,
            'label_produit'       => $this->label_produit,
            'description_produit' => $this->description_produit,
            'prix_produit'        => $this->prix_produit,
            'quantity_produit'    => $this->quantity_produit,
            'type_produit'        => $this->type_produit,
            'id_bloc'             => $this->id_bloc,
            'bloc'                => $this->whenLoaded('bloc', fn () => $this->bloc->label_bloc),
            'created_at'          => $this->created_at?->toIso8601String(),
        ];
    }
}
