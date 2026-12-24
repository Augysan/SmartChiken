<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProduitResource;
use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProduitsController extends Controller
{
    private const TYPES = ['OEUF', 'POULE', 'NUTRITION', 'DECHET'];
    private const TRIS = ['label_produit', 'prix_produit', 'quantite_produit', 'created_at'];

    /** GET /api/produits?type=OEUF&id_bloc=2&q=poulet&prix_max=5000&en_stock=1&tri=prix_produit&ordre=desc&per_page=20 */
    public function index(Request $request)
    {
        $request->validate([
            'type'     => ['nullable', Rule::in(self::TYPES)],
            'id_bloc'  => ['nullable', 'integer'],
            'q'        => ['nullable', 'string', 'max:50'],
            'prix_min' => ['nullable', 'numeric', 'min:0'],
            'prix_max' => ['nullable', 'numeric', 'min:0'],
            'tri'      => ['nullable', Rule::in(self::TRIS)],
            'ordre'    => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $produits = Produits::query()
            ->with('bloc') // 1 requête pour tous les blocs, au lieu d'1 par produit
            ->when($request->filled('type'), fn($q) => $q->where('type_produit', $request->type))
            ->when($request->filled('id_bloc'), fn($q) => $q->where('id_bloc', $request->id_bloc))
            ->when($request->filled('q'), fn($q) => $q->where('label_produit', 'like', '%' . $request->q . '%'))
            ->when($request->filled('prix_min'), fn($q) => $q->where('prix_produit', '>=', $request->prix_min))
            ->when($request->filled('prix_max'), fn($q) => $q->where('prix_produit', '<=', $request->prix_max))
            ->when($request->boolean('en_stock'), fn($q) => $q->where('quantite_produit', '>', 0))
            ->orderBy($request->input('tri', 'label_produit'), $request->input('ordre', 'asc'))
            ->paginate($request->integer('per_page', 20))
            ->withQueryString();

        return ProduitResource::collection($produits);
    }

    public function show(Produits $produit)
    {
        return new ProduitResource($produit->load('blocs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regles());
        $data['id_user'] = $this->utilisateurCourant($request)->id_user; // l'auteur est l'utilisateur connecté

        $produit = Produits::create($data);

        return (new ProduitResource($produit->load('blocs')))->response()->setStatusCode(201);
    }

    public function update(Request $request, Produits $produit)
    {
        $produit->update($request->validate($this->regles()));

        return new ProduitResource($produit->load('blocs'));
    }

    public function destroy(Produits $produit)
    {
        if ($produit->lignes()->exists()) {
            return response()->json([
                'message' => 'Ce produit figure dans des commandes : mettez son stock à 0 au lieu de le supprimer.',
            ], 409);
        }

        $produit->delete();

        return response()->noContent();
    }

    private function regles(): array
    {
        return [
            'label_produit'       => ['required', 'string', 'max:50'],
            'description_produit' => ['required', 'string', 'max:1000'],
            'prix_produit'        => ['required', 'numeric', 'min:0', 'max:99999999'],
            'quantite_produit'    => ['required', 'integer', 'min:0'],
            'type_produit'        => ['required', Rule::in(self::TYPES)],
            'id_bloc'             => ['required', 'integer', 'exists:blocs,id_bloc'],
        ];
    }
}
