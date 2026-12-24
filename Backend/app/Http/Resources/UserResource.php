<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_user'     => $this->id_user,
            'nom_user'    => $this->nom_user,
            'prenom_user' => $this->prenom_user,
            'email_user'  => $this->email_user,
            'phone_user'  => $this->phone_user,
            'sexe_user'   => $this->sexe_user,
            'login_user'  => $this->login_user,
            'statut_user' => $this->statut_user,
            'roles'       => $this->whenLoaded('roles', fn () => $this->roles->pluck('label_role')),
            'created_at'  => $this->created_at?->toIso8601String(),
        ];
    }
}
