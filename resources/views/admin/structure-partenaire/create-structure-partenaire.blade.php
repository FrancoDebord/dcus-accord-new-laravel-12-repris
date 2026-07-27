    @extends('admin.index')



    @php

        $action=route("structure-partenaire.store");
        $method="POST";

        if($structureAffilieePartenaire->id){

            $action=route("structure-partenaire.update",$structureAffilieePartenaire->id);
            $method="PUT";
        }
    @endphp


    @section('title')
        Ajouter ou modifier une structure à un partenaire
    @endsection

    @section('header-title')
        Ajouter ou modifier une structure à un partenaire
    @endsection

    @section('content')

        <section class="section-bg">

            <div class="container-fluid">

                @if (session("message"))

                <div class="row mb-2">

                    <div class="col-12 alert alert-success text-center">
                        {{ session("message") }}
                    </div>
                </div>
                @endif

                @if ($errors->any())
                <div class="alert alert-danger row mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif


                <div class="row mb-2 mtop-20">
                    <div class="col-12">

                        <a href="{{ route("structure-partenaire.index") }}" class="btn btn-primary">Retour</a>
                    </div>
                </div>

                <div class="row">

                    <div class="col-12">
                        <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de la structure</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur les structures affiliées.</p>

                            <form action="{{ $action }}" method="POST">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}"/>
                                <input type="hidden" name="agree" value="1">

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Nom de la structure <strong class="text-danger"> (*) </strong></label>
                                        <input type="text" value="{{ old("intitule")??$structureAffilieePartenaire->intitule??"" }}" name="intitule" id="intitule" placeholder="Nom de la structure" class="form-control slugify @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Sigle</label>
                                        <input type="text" value="{{ old("sigle")??$structureAffilieePartenaire->sigle??"" }}" placeholder="Le sigle de cette structure" id="sigle" name="sigle" class="form-control @error('sigle') is-invalid @enderror">

                                        @error('sigle')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Téléphone</label>
                                        <input type="tel" name="tel" value="{{ old("tel")??$structureAffilieePartenaire->tel??"" }}"  id="tel" placeholder="Contact de la structure" class="form-control @error('tel') is-invalid @enderror">

                                        @error('tel')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Boîte postale</label>
                                        <input type="text" value="{{ old("bp")??$structureAffilieePartenaire->bp??"" }}"  placeholder="BP de cette structure" id="bp" name="bp" class="form-control @error('bp') is-invalid @enderror">

                                        @error('bp')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Adresse Electronique</label>
                                        <input type="email" value="{{ old("email")??$structureAffilieePartenaire->email??"" }}"  name="email" id="email" placeholder="Email de la structure" class="form-control @error('email') is-invalid @enderror">

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Partenaire responsable de cette structure <strong class="text-danger"> (*) </strong></label>

                                        <select name="partenaire_parent_id" id="partenaire_parent_id" data-live-search="true" class="selectpicker form-control @error('partenaire_parent_id') is-invalid @enderror" >
                                            <option value="">Sélectionner le partenaire</option>

                                            @php

                                                $actuel = old("partenaire_parent_id")??$structureAffilieePartenaire->partenaire_parent_id??request("partenaire_parent_id")??"";
                                            @endphp

                                            @forelse ($list_partenaires as $key=>$partenaire)

                                                <option value="{{ $partenaire->id }}" @selected($actuel == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('partenaire_parent_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>


                                    <div class="form-group col-12">
                                        <label class="form-control-label">Brève présentation de cette structure</label>

                                        @php
                                            $breve_presentation = old("breve_presentation")??$structureAffilieePartenaire->breve_presentation??"";
                                        @endphp


                                        <textarea name="breve_presentation" id="breve_presentation" class="form-control zone_texte @error('breve_presentation') is-invalid @enderror" cols="30" rows="10">{{ $breve_presentation }}</textarea>

                                        @error('breve_presentation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>


                                </div>
                            <div class="form-group">
                                <button type="submit" value="Signin" class="btn btn-primary">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer la structure
                                </button>
                                <button type="reset" value="Signin" class="btn btn-danger">
                                    <i class="fa fa-eraser">&nbsp;</i> Effacer les champs
                                </button>
                            </div>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @endsection
