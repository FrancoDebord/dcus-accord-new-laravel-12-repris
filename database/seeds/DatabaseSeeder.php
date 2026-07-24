<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory(2)->create();

        $this->call(PaysSeeder::class);
        $this->call(NatureAccordSeeder::class);
        $this->call(PilierSeeder::class);
        $this->call(OrganeTuelleSeeder::class);
        $this->call(AxeSeeder::class);
        $this->call(SecteurActiviteProjetSeeder::class);
        $this->call(ArrimageOddSeeder::class);
        $this->call(ArrimagePndSeeder::class);
        $this->call(ObjectifPlanStrategiqueStructureSeeder::class);
        $this->call(DepartementSeeder::class);
        $this->call(EtapeAccordSeeder::class);
        $this->call(PartenaireSeeder::class);
        $this->call(StructureAffilieePartenaireSeeder::class);
        $this->call(AccordCooperationSeeder::class);
        $this->call(AccordCooperationPartenaireRelationshipSeeder::class);
        $this->call(PivotAccordEtapeSeeder::class);
        $this->call(EtablissementCibleAccordCooperationSeeder::class);
        $this->call(PivotAccordNatureAccordSeeder::class);
        $this->call(ProjetSeeder::class);
        $this->call(CommuneSeeder::class);
        $this->call(ArrondissementSeeder::class);
        $this->call(VillageSeeder::class);
        $this->call(ParticipantsSeeder::class);
        $this->call(ActiviteHorsProjetSeeder::class);
        $this->call(TypeBesoinSeeder::class);
        $this->call(InfosBesoinSeeder::class);
        $this->call(BesoinSeeder::class);
        $this->call(PartenaireBesoinSeeder::class);
        $this->call(TypePartenaireSeeder::class);
    }
}
