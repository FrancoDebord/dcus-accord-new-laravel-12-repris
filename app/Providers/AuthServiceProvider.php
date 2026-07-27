<?php

namespace App\Providers;

use App\Models\Accord;
use App\Models\Axe;
use App\Models\ArrimageOdd;
use App\Models\ArrimagePnd;
use App\Models\EtapeAccord;
use App\Models\NatureAccord;
use App\Models\ObjectifPlanStrategiqueStructure;
use App\Models\OrganeTutelle;
use App\Models\Partenaire;
use App\Models\Pilier;
use App\Models\SecteurActiviteProjet;
use App\Policies\AccordPolicy;
use App\Policies\PartenairePolicy;
use App\Policies\ReferentielPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Axe::class => ReferentielPolicy::class,
        Pilier::class => ReferentielPolicy::class,
        OrganeTutelle::class => ReferentielPolicy::class,
        SecteurActiviteProjet::class => ReferentielPolicy::class,
        ArrimageOdd::class => ReferentielPolicy::class,
        ArrimagePnd::class => ReferentielPolicy::class,
        ObjectifPlanStrategiqueStructure::class => ReferentielPolicy::class,
        NatureAccord::class => ReferentielPolicy::class,
        EtapeAccord::class => ReferentielPolicy::class,
        Partenaire::class => PartenairePolicy::class,
        Accord::class => AccordPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
