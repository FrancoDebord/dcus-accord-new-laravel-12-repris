<section id="counts" class="counts">
    <div class="container">

      <div class="text-center section-title">
        <h2>Nos chiffres clés</h2>
        <p> Voici quelques chiffres découlant de nos activités de coopération depuis des années .</p>
      </div>

      <div class="row counters">

        <div class="col-lg-2 col-6 text-center ">
          <h1  class="display-4 bold"><span data-toggle="counter-up">{{ number_format($nb_partenaires,0,".", ",")  }}</span></h1>
          <p class="text-muted text-sm">Partenaires</p>
        </div>

        <div class="col-lg-2 col-6 text-center">
          <h1  class="display-4 bold"><span data-toggle="counter-up">{{ number_format($nb_acccord_cadre,0,".", ",")  }}</span></h1>
          <p class="text-muted text-sm">Accords cadres</p>
        </div>
        <div class="col-lg-2 col-6 text-center">
          <h1  class="display-4 bold"><span data-toggle="counter-up">{{ number_format($nb_accord_cooperation,0,".", ",")   }}</span></h1>
          <p class="text-muted text-sm">Tous Accords de coopération confondus</p>
        </div>

        <div class="col-lg-3 col-6 text-center">
          <h1  class="display-4 bold"><span data-toggle="counter-up">{{ number_format($nb_projets,0,".", ",") }}</span></h1>
          <p class="text-muted text-sm">Projets</p>
        </div>

        <div class="col-lg-3 col-12 text-center">
          <h1 class="display-4 bold"><span data-toggle="counter-up">{{ number_format($nb_sous_structures,0,".", ",")  }}</span></h1>
          <p class="text-muted text-sm">Sous structures</p>
        </div>

      </div>

    </div>
  </section><!-- End Counts Section -->
