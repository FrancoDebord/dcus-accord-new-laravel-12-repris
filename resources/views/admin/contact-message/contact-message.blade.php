@extends('admin.index')


@section('header-title')
    Les messages de contact
@endsection

@section('title')
    Les messages de contact
@endsection


@section('js')
    <script>

        $(function(e){

            $('#table-message').DataTable();

            $('.lire-message').on("click",function(e){

                alertify.alert("Contenu message",$(this).data("message"));
            });
        })
    </script>
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">


            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des messages contact</h3>
            </div>
            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm  " id="table-message">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th data-toggle="tooltip" content="">Expéditeur</th>
                                <th data-toggle="tooltip" content="">Objet</th>
                                <th data-toggle="tooltip" content="">Message</th>
                                <th data-toggle="tooltip" content="">Email</th>
                                <th data-toggle="tooltip" content="">Date d'envoi</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>


                            @forelse ($messages as $message)
                                <tr class="" >
                                    <th scope="row">{{ $message->id }}</th>
                                    <td>{{ $message->nom }}</td>
                                    <td>
                                        {{ $message->objet }}
                                    </td>
                                    <td>
                                        {{ $message->message }}
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $message->email }}">
                                        {{ $message->email }}
                                        </a>
                                    </td>

                                    <td>
                                        {{ $message->created_at->format("d/m/Y à H:i") }}
                                    </td>

                                    <td>
                                        <a href="#" class="btn btn-success btn-sm lire-message" 
                                        data-toggle="tooltip" title="Lire le message" data-message="{{ $message->message }}">
                                                <i class="fa fa-eye">&nbsp;</i>
                                        </a>
                                    </td>
                                   
                                </tr>
                            @empty
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th data-toggle="tooltip" content="">Expéditeur</th>
                                <th data-toggle="tooltip" content="">Objet</th>
                                <th data-toggle="tooltip" content="">Message</th>
                                <th data-toggle="tooltip" content="">Email</th>
                                <th data-toggle="tooltip" content="">Date d'envoi</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection
