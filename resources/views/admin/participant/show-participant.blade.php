@extends('admin.index')

@section('header-title')
    Visualisation des informations sur les participants
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                  <a href="{{ route("participant.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations relatives aux participants</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom et Prénoms : </h4>
                                    {{ $participant->nom_complet }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Civilité : </h4>
                                    {{ $participant->civilite }}
                                </div>

                                <div class="col-12 mt-3">

                                    @can('update', $participant)
                                        <a href="{{ route("participant.edit",$participant->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan

                                    @can('delete', $participant)
                                        <a href="#" class="btn btn-danger btn-supprimer-participant" data-id="{{ $participant->id }}"
                                            data-delete-url="{{ route('participant.destroy', $participant->id) }}"
                                            data-redirect="{{ route('participant.index') }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet participant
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
