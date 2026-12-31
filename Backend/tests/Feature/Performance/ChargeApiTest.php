<?php

namespace Tests\Feature\Performance;

use Database\Seeders\ChargeSeeder;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('charge')]
class ChargeApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(ChargeSeeder::class);
    }

    /**
     * Exécute une requête et retourne :
     * [réponse HTTP, nombre de requêtes SQL, durée en ms].
     */
    private function mesurer(callable $requete): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $debut = hrtime(true);

        $reponse = $requete();

        $duree = (hrtime(true) - $debut) / 1e6;
        $nombreRequetes = count(DB::getQueryLog());

        DB::disableQueryLog();

        return [$reponse, $nombreRequetes, $duree];
    }

    public function test_le_catalogue_reste_rapide_avec_10_000_produits(): void
    {
        [$reponse, $requetes, $ms] = $this->mesurer(
            fn() => $this->getJson(
                '/api/produits?per_page=50&type=POULE&en_stock=1&tri=prix_produit&ordre=desc'
            )
        );

        $reponse->assertOk()->assertJsonCount(50, 'data');

        $this->assertLessThanOrEqual(
            3,
            $requetes,
            "N+1 ? $requetes requêtes SQL pour une page"
        );

        $this->assertLessThan(
            500,
            $ms,
            "Page du catalogue trop lente : $ms ms"
        );
    }

    public function test_la_derniere_page_est_aussi_rapide_que_la_premiere(): void
    {
        $derniere = $this->getJson('/api/produits?per_page=50')
            ->json('meta.last_page');

        [$reponse,, $ms] = $this->mesurer(
            fn() => $this->getJson("/api/produits?per_page=50&page=$derniere")
        );

        $reponse->assertOk();

        $this->assertLessThan(
            500,
            $ms,
            "Dernière page trop lente : $ms ms"
        );
    }
}
