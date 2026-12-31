<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Blocs;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Support\Benchmark;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('smartchicken:comparer-insertion {nombre=1000}', function (int $nombre) {

    // Notre expérience sera construite ici.
    DB::beginTransaction();

    $bloc = Blocs::factory()->create();

    $gerant = User::factory()->avecRole('GERANT')->create();

    $ids = [
        'id_bloc' => $bloc->id_bloc,
        'id_user' => $gerant->id_user,
    ];
    $resultats['A'] = Benchmark::measure(
        fn() => Produits::factory()->count(intdiv($nombre, 10))->create()
    ) * 10;
    $resultats['B'] = Benchmark::measure(
        fn() => Produits::factory()->count($nombre)->create($ids)
    );
    $resultats['C'] = Benchmark::measure(function () use ($nombre, $ids) {
        return Produits::factory()->count($nombre)->make($ids)
            ->map(fn($p) => $p->getAttributes() + ['created_at' => now(), 'updated_at' => now()])
            ->chunk(500)
            ->each(function ($paquet) {
                DB::table('produits')->insert($paquet->values()->all());
            });
    });

    DB::rollBack();

    $this->table(
        ['Méthode', 'Temps (ms)'],
        collect($resultats)->map(fn($temps, $methode) => [$methode, $temps])->values()->all()
    );
})->purpose('Compare les vitesses d’insertion de produits');
