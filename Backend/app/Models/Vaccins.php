<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vaccins extends Model
{
    protected $table = 'vaccins';

    protected $primaryKey = 'id_vaccin';

    protected $fillable = [
        'label_vaccin',
        'prix_vaccin',
    ];

    protected function casts(): array
    {
        return [
            'prix_vaccin' => 'integer',
        ];
    }

    public function blocs(): BelongsToMany
    {
        return $this->belongsToMany(Blocs::class, 'bloc_vaccin', 'id_vaccin', 'id_bloc');
    }

    public function test_vacciner_un_bloc_puis_retirer_le_vaccin(): void
{
    $this->connecterEnTantQue('GERANT');

    $bloc = $this->creerBloc('Bloc Vaccination');
    $vaccin = $this->creerVaccin([
        'label_vaccin' => 'Newcastle',
    ]);

    // Associer le vaccin au bloc
    $this->postJson("/api/blocs/{$bloc->id_bloc}/vaccins", [
        'id_vaccin' => $vaccin->id_vaccin,
    ])
        ->assertCreated()
        ->assertJsonPath('data.vaccins.0.label_vaccin', 'Newcastle');

    // Vérifier l'absence de doublon
    $this->postJson("/api/blocs/{$bloc->id_bloc}/vaccins", [
        'id_vaccin' => $vaccin->id_vaccin,
    ])
        ->assertCreated();

    $this->assertDatabaseCount('bloc_vaccin', 1);

    // Retirer le vaccin
    $this->deleteJson(
        "/api/blocs/{$bloc->id_bloc}/vaccins/{$vaccin->id_vaccin}"
    )->assertNoContent();

    // Vérifier que l'association a disparu
    $this->assertDatabaseMissing('bloc_vaccin', [
        'id_bloc' => $bloc->id_bloc,
        'id_vaccin' => $vaccin->id_vaccin,
    ]);

    // Retirer une seconde fois : l'association n'existe plus
    $this->deleteJson(
        "/api/blocs/{$bloc->id_bloc}/vaccins/{$vaccin->id_vaccin}"
    )->assertNotFound();
}
}
