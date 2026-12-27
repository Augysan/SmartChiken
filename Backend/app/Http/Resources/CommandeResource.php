<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommandeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_commande'     => $this->id_commande,
            'date_commande'   => $this->date_commande?->toDateString(),
            'statut_commande' => $this->statut_commande,
            'total_commande'  => $this->total_commande,
            'client'          => $this->whenLoaded('user', fn () => trim($this->user->nom_user.' '.$this->user->prenom_user)),
            'nombre_lignes'   => $this->whenCounted('lignes'),
            'lignes'          => $this->whenLoaded('lignes', fn () => $this->lignes->map(fn ($l) => [
                'id_produit'    => $l->id_produit,
                'label_produit'       => $l->relationLoaded('produit') ? $l->produit->label_produit : null,
                'quantite'      => $l->quantite,
                'prix_unitaire' => $l->prix_unitaire,
                'sous_total'    => $l->quantite * $l->prix_unitaire,
            ])),
        ];
    }
}
