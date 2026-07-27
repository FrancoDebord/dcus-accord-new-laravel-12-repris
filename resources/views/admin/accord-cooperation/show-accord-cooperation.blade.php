@extends('admin.index')

@section('header-title')
    Visualisation des infos sur les accords de coopération
@endsection
@section('title')
    Visualisation des infos sur les accords de coopération
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('accord-cooperation.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de l'accord de coopération :
                                <span class="badge-warning p-2">{{ $accordCooperation->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Référence : </h4>
                                    {{ $accordCooperation->reference_accord ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Statut : </h4>
                                    {{ $accordCooperation->statut->label() }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de signature : </h4>
                                    {{ $accordCooperation->date_signature->format('d/m/Y') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Durée : </h4>
                                    {{ $accordCooperation->duree_annee ? $accordCooperation->duree_annee . ' an(s)' : '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Domaine : </h4>
                                    {{ $accordCooperation->domaine ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nature(s) : </h4>
                                    {{ $accordCooperation->natures->pluck('intitule_nature')->implode(', ') ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Accord-cadre de rattachement : </h4>
                                    @if ($accordCooperation->accordParent)
                                        <a href="{{ route('accord-cadre.show', $accordCooperation->accordParent->id) }}">{{ $accordCooperation->accordParent->intitule }}</a>
                                    @else
                                        -
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Document : </h4>
                                    @if ($accordCooperation->document_url)
                                        <a href="{{ asset($accordCooperation->document_url) }}" target="_blank">Télécharger</a>
                                    @else
                                        -
                                    @endif
                                </div>

                                <div class="col-12 mt-3">
                                    <h4>Résumé : </h4>
                                    {{ $accordCooperation->resume ?: '-' }}
                                </div>
                                <div class="col-12 mt-3">
                                    <h4>Description complète : </h4>
                                    {!! nl2br(e($accordCooperation->description_complete ?: '-')) !!}
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $accordCooperation)
                                        <a href="{{ route('accord-cooperation.edit', $accordCooperation->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan
                                    @can('delete', $accordCooperation)
                                        <a href="#" class="btn btn-danger btn-supprimer-accord" data-id-accord-cooperation="{{ $accordCooperation->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet accord
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Partenaires</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>Partenaire béninois (initiateur) :</strong>
                                @if ($accordCooperation->partenairePrincipal)
                                    <a href="{{ route('partenaire.show', $accordCooperation->partenairePrincipal->id) }}">{{ $accordCooperation->partenairePrincipal->intitule }}</a>
                                @else
                                    Partenaire supprimé
                                @endif
                            </p>
                            <ul>
                                @forelse ($accordCooperation->partenaires->whereNotIn('pivot.role', ['partie_beninoise', 'etablissement_cible']) as $partenaire)
                                    <li>
                                        <a href="{{ route('partenaire.show', $partenaire->id) }}">{{ $partenaire->intitule }}</a>
                                        ({{ $partenaire->pivot->role->label() }})
                                    </li>
                                @empty
                                    <li>Aucun autre partenaire</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Établissements cibles</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($accordCooperation->partenaires->where('pivot.role', 'etablissement_cible') as $etablissement)
                                    <li>
                                        @if ($etablissement->id)
                                            <a href="{{ route('structure-partenaire.show', $etablissement->id) }}">{{ $etablissement->pivot->appellation ?: $etablissement->intitule }}</a>
                                        @else
                                            {{ $etablissement->pivot->appellation ?: 'Tous les établissements' }}
                                        @endif
                                    </li>
                                @empty
                                    <li>Aucun établissement cible</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Étapes de suivi</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($accordCooperation->etapes as $etape)
                                    <li>
                                        {{ $etape->intitule }} — {{ optional($etape->pivot->date_etape)->format('d/m/Y') }}
                                        @if ($etape->pivot->info)
                                            ({{ $etape->pivot->info }})
                                        @endif
                                    </li>
                                @empty
                                    <li>Aucune étape enregistrée</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Projets liés à cet accord</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($accordCooperation->projets as $projet)
                                    <li>{{ $projet->intitule_projet }}</li>
                                @empty
                                    <li>Aucun projet lié pour le moment</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
