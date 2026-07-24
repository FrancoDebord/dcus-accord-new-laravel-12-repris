    <section id="search-accord1s" class=" py-0  relative  d-sm-noned-md-block">
        <div class="container">
            <div class="row  " data-aos="zoom-in">
                <div class="col-md-12">
                    <div class="bg-white py-2 shadow-sm rounded-top mb-2">
                        <div class="card-body">

                                <div class="py-2">
                                    <form action="{{ route("rechercher_accord") }}"  method="GET" class="row pb-2">
                                    <div class=" col-md-10 col-sm-10 mx-auto d-xs-none text-sm pb-2">
                                        <div class="row px-3">
                                        <div class="col-12 col-lg-3">
                                            <h3 class=" text-uppercase text-lg-right mt-2 text-sm">Rechercher un accord</h3>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <input type="text" placeholder="Saisir le mot à rechercher..." name="q" value="{{ request("q") }}" id="mot_cle" class="form-control rounded-sm no-bg">

                                        </div>
                                        <div class="order-sm-last col-12 col-lg-3 d-none d-lg-inline">

                                                <button type="submit" class="btn btn-warning  mt-md-0 mt-sm-2 font-bold rounded-sm"><span class='icon-magnifier'></span> Rechercher</button>
                                                </div>
                                        </div>
                                        </div>
                                    </div>
                                    <div class=" col-sm-10 mx-auto d-xs-none text-sm pb-2">
                                        <div class="row">

                                            <div class="col-12 col-md-4 d-none__">
                                            <input type="hidden" name="action" value="search"/>
                                            <label for="type_document" class="col-jaune__ text-muted bold text-uppercase">Type d'accord</label>
                                            <select name="type_document" id="type_document" class="form-control no-bg">
                                                {{-- <option value="tout">Tous les documents</option> --}}
                                                <option {{request('type_document')=="accord_cooperation"?'selected':''}} value="accord_cooperation">Accords de coopération</option>
                                                <option {{request('type_document')=="accord_cadre"?'selected':''}} value="accord_cadre">Accords cadres</option>
                                            </select>
                                            </div>

                                            <div class="col-12 col-md-4 ">
                                                <label for="date_debut " class="col-jaune__ text-muted bold text-uppercase">Du</label>
                                                <input type="date" name="date_debut" value="{{ request("date_debut") }}" id="date_debut" class="form-control  no-bg">
                                            </div>

                                            <div class="col-12 col-md-4 ">
                                                <label for="date_fin " class="col-jaune__ text-muted bold text-uppercase">Au</label>
                                                <input type="date" name="date_fin" value="{{ request("date_fin") }}" id="date_fin" class="form-control  no-bg">
                                            </div>
                                             <div class="col-12 col-md-4 d-lg-none mt-4 mt-lg-0">
                                                      <button type="submit" class="btn btn-warning w-100  mt-md-4 mt-sm-4 font-bold rounded-sm"><span class='icon-magnifier'></span> Rechercher</button>


                                              </div>
                                        </div>
                                        </div>

                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Cliens Section -->
