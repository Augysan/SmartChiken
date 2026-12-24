<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommandeResource;
use App\Models\Commandes;
use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CommandesController extends Controller
{
    /** GET /api/commandes?statut=EN_COURS : un client ne voit que ses commandes */
    public function index(Request $request)
    {
        $request->validate([
            'statut'   => ['nullable', Rule::in(['EN_COURS', 'LIVREE', 'ANNULEE'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $user = $this->utilisateurCourant($request);

        $commandes = Commandes::query()
            ->with('user')
            ->withCount('lignes')
            ->when(! $user->aUnRole('ADMIN', 'GERANT'), fn($q) => $q->where('id_user', $user->id_user))
            ->when($request->filled('statut'), fn($q) => $q->where('statut_commande', $request->statut))
            ->orderByDesc('id_commande')
            ->paginate($request->integer('per_page', 20))
            ->withQueryString();

        return CommandeResource::collection($commandes);
    }

    public function show(Request $request, Commandes $commande)
    {
        $this->verifierAcces($request, $commande);

        return new CommandeResource($commande->load('user', 'lignes.produits'));
    }

    /** POST /api/commandes  { "lignes": [ { "id_produit": 1, "quantite": 3 } ] } */
    public function store(Request $request)
    {
        $data = $request->validate([
            'lignes'              => ['required', 'array', 'min:1', 'max:50'],
            'lignes.*.id_produit' => ['required', 'integer', 'distinct', 'exists:produits,id_produit'],
            'lignes.*.quantite'   => ['required', 'integer', 'min:1', 'max:10000'],
        ]);
        $client = $this->utilisateurCourant($request);

        // Tout ou rien : si une ligne échoue, rien n'est enregistré et aucun stock ne bouge
        $commande = DB::transaction(function () use ($data, $client) {
            $produits = Produits::whereIn('id_produit', array_column($data['lignes'], 'id_produit'))
                ->lockForUpdate() // MySQL : bloque ces produits jusqu'à la fin de la transaction
                ->get()
                ->keyBy('id_produit');

            $total = 0;
            $erreurs = [];
            foreach ($data['lignes'] as $i => $ligne) {
                $produit = $produits[$ligne['id_produit']];
                if ($produit->quantite_produit < $ligne['quantite']) {
                    $erreurs["lignes.$i.quantite"] = "Stock insuffisant pour « {$produit->label_produit} » : {$produit->quantite_produit} disponible(s).";
                }
                $total += $produit->prix_produit * $ligne['quantite']; // le prix vient de la base, jamais du client
            }
            if ($erreurs) {
                throw ValidationException::withMessages($erreurs);
            }

            $commande = Commandes::create([
                'date_commande'   => now()->toDateString(),
                'statut_commande' => 'EN_COURS',
                'total_commande'  => (int) round($total),
                'id_user'         => $client->id_user,
            ]);

            foreach ($data['lignes'] as $ligne) {
                $produit = $produits[$ligne['id_produit']];
                $commande->lignes()->create([
                    'id_produit'    => $produit->id_produit,
                    'quantite'      => $ligne['quantite'],
                    'prix_unitaire' => $produit->prix_produit,
                ]);
                $produit->decrement('quantite_produit', $ligne['quantite']);
            }

            return $commande;
        });

        return (new CommandeResource($commande->load('user', 'lignes.produits')))
            ->response()->setStatusCode(201);
    }

    /** PATCH /api/commandes/{commande}/statut  { "statut_commande": "LIVREE" } */
    public function changerStatut(Request $request, Commandes $commande)
    {
        $data = $request->validate([
            'statut_commande' => ['required', Rule::in(['LIVREE', 'ANNULEE'])],
        ]);

        if ($commande->statut_commande !== 'EN_COURS') {
            return response()->json([
                'message' => "Cette commande est déjà {$commande->statut_commande} : son statut ne peut plus changer.",
            ], 409);
        }

        DB::transaction(function () use ($commande, $data) {
            if ($data['statut_commande'] === 'ANNULEE') { // on remet les produits en stock
                foreach ($commande->lignes as $ligne) {
                    Produits::whereKey($ligne->id_produit)->increment('quantite_produit', $ligne->quantite);
                }
            }
            $commande->update(['statut_commande' => $data['statut_commande']]);
        });

        return new CommandeResource($commande->load('user', 'lignes.produit'));
    }

    private function verifierAcces(Request $request, Commandes $commande): void
    {
        $user = $this->utilisateurCourant($request);

        if ($commande->id_user !== $user->id_user && ! $user->aUnRole('ADMIN', 'GERANT')) {
            abort(403, 'Cette commande ne vous appartient pas.');
        }
    }
}
