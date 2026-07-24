@extends('admin.index')

@php
        $route=route("news.store");
        $method="POST";

        if($actualite->id){

            $route=route("news.update",$actualite->id);
            $method = "PUT";
        }
@endphp


@section('title')
    Créer une actualité 
@endsection


@section('css')
    <link rel="stylesheet" href="{{ asset('storage/assets/summernote/summernote.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sotrage/assets/fileinput/css/fileinput.min.css') }}">
@endsection

@section('js')

    <script src="{{ asset('storage/assets/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('storage/assets/fileinput/js/fileinput.min.js') }}"></script>

    <script>
        $(function(){

            // $('#contenu').summernote({
            //     placeholder: 'Contenu de l\'actualité',
            //     tabsize: 2,
            //     height: 500
            //     });

                $("#images").fileinput(
                    {
                        'showUpload':false,
                        'previewFileType':'any',
                        'allowedFileTypes': ['image'],    // allow only images
                        'showCancel': false,
                        'showRemove': false,
                        'initialPreviewAsData': true,
                    }
                );
                $("#fichiers").fileinput(
                    {
                        'showUpload':false,
                        'previewFileType':'any',
                        'allowedFileTypes': ['pdf'],    // allow only PDFs
                        'showCancel': false,
                        'showRemove': false,
                        'initialPreviewAsData': true,
                    }
                );

        })
    </script>

@endsection

@section('header-title')
    Créer une actualité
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

              <a href="{{ route("news.index") }}" class="btn btn-primary">Retour</a>
            </div>
        </div>

    

        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Créer une nouvelle actualité</h3>
        </div>

        <div class="card-body bg-white has-shadow">

            <form action="{{ $route }}" method="POST" class="w-100" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="_method" value="{{ $method }}">
                <div class="row">

                    <div class="form-group col-12 col-sm-6">
                        <label for="titre_actualite">Titre de l'actualité</label>
                        <input type="text" name="titre_actualite" value="{{ old("titre_actualite")??$actualite->titre_actualite??"" }}" class="form-control" id="titre_actualite"/>
                    </div>

                    <div class="form-group col-12 col-sm-6">
                        <label for="date_actu">Date de l'actualité</label>
                        <input type="date" name="date_actu" value="{{ old("date_actu")??$actualite->date_actu??"" }}" class="form-control" id="date_actu"/>
                    </div>

                    <div class="form-group col-12 col-sm-6">
                        <label for="resume_actu">Résumé de l'actualité (Accroche) 150 caractères maxi </label>

                        <textarea name="resume_actu" id="resume_actu" cols="30" rows="10" class="form-control" maxlength="150">{{ old("resume_actu")??$actualite->resume_actu??"" }}</textarea>
                    </div>
                    <div class="form-group col-12 col-sm-6">
                        <label for="contenu">Contenu de l'actualité</label>

                        <textarea name="contenu" id="contenu" cols="30" rows="10" class="form-control">{{ old("contenu")??$actualite->contenu??"" }}</textarea>
                    </div>


                    <div class="form-group col-12">
                        <label for="images">Des images pour l'actualité </label>
                        <input type="file" name="images[]" multiple class="form-control" id="images"/>
                    </div>
                    <div class="form-group col-12">
                        <label for="fichiers">Autres fichiers </label>
                        <input type="file" name="fichiers[]" multiple class="form-control" id="fichiers"/>
                    </div>


                    <div class="form-group col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i>
                            Sauvegarder l'actualité
                        </button>
                    </div>
                </div>



            </form>
        </div>

    </div>
</section>


@endsection