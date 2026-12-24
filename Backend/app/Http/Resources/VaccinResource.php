<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VaccinResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id_vaccin'    => $this->id_vaccin,
            'label_vaccin' => $this->label_vaccin,
            'prix_vaccin'  => $this->prix_vaccin,
            // présent seulement quand le vaccin est lu à travers un bloc
            'administre_le'=> $this->whenPivotLoaded('bloc_vaccin', fn () => $this->pivot->created_at?->toIso8601String()),
        ];
    }
}
