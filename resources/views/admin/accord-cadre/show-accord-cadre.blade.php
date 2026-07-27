@extends('admin.index')

@section('header-title')
    Visualisation des infos sur les accords cadres
@endsection
@section('title')
    Visualisation des infos sur les accords cadres
@endsection


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('accord-cadre.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de l'accord-cadre :
                                <span class="badge-warning p-2">{{ $accordCadre->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Référence : </h4>
                                    {{ $accordCadre->reference_accord ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Statut : </h4>
                                    {{ $accordCadre->statut->label() }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de signature : </h4>
                                    {{ $accordCadre->date_signature->format('d/m/Y') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Durée : </h4>
                                    {{ $accordCadre->duree_annee ? $accordCadre->duree_annee . ' an(s)' : '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Institution ou pays partenaire : </h4>
                                    @if ($accordCadre->partenairePrincipal)
                                        <a href="{{ route('partenaire.show', $accordCadre->partenairePrincipal->id) }}">{{ $accordCadre->partenairePrincipal->intitule }}</a>
                                    @else
                                        Partenaire supprimé
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nature(s) : </h4>
                                    {{ $accordCadre->natures->pluck('intitule_nature')->implode(', ') ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Document : </h4>
                                    @if ($accordCadre->document_url)
                                        <a href="{{ asset($accordCadre->document_url) }}" target="_blank">Télécharger</a>
                                    @else
                                        -
                                    @endif
                                </div>

                                <div class="col-12 mt-3">
                                    <h4>Résumé : </h4>
                                    {{ $accordCadre->resume ?: '-' }}
                                </div>

                                <div class="col-12 mt-3">
                                    <h4>Autres signataires : </h4>
                                    <ul>
                                        @forelse ($accordCadre->partenaires->where('pivot.role', '!=', 'partie_beninoise') as $partenaire)
                                            <li>
                                                <a href="{{ route('partenaire.show', $partenaire->id) }}">{{ $partenaire->intitule }}</a>
                                                ({{ $partenaire->pivot->role->label() }})
                                            </li>
                                        @empty
                                            <li>Aucun autre signataire</li>
                                        @endforelse
                                    </ul>
                                </div>

                                <div class="col-12 mt-3">
                                    <h4>Accords de coopération rattachés à cet accord-cadre : </h4>
                                    <ul>
                                        @forelse ($accordCadre->accordsEnfants as $enfant)
                                            <li><a href="{{ route('accord-cooperation.show', $enfant->id) }}">{{ $enfant->intitule }}</a></li>
                                        @empty
                                            <li>Aucun accord de coopération rattaché</li>
                                        @endforelse
                                    </ul>
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $accordCadre)
                                        <a href="{{ route('accord-cadre.edit', $accordCadre->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan
                                    @can('delete', $accordCadre)
                                        <a href="#" class="btn btn-danger btn-supprimer-accord-cadre" data-id-accord-cadre="{{ $accordCadre->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet accord
                                        </a>
                                    @endcan
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
