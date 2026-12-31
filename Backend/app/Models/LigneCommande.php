<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{

    use HasFactory;
    protected $table = 'ligne_commande';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = true;

    protected $fillable = [
        'id_commande',
        'id_produit',
        'quantite',
        'prix_unitaire',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'float',
    ];

    public function commande()
    {
        return $this->belongsTo(
            Commandes::class,
            'id_commande',
            'id_commande'
        );
    }

    public function produit()
    {
        return $this->belongsTo(
            Produits::class,
            'id_produit',
            'id_produit'
        );
    }
}
