@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        @if (session('message'))
            <div class="row mb-2">
                <div class="col-12 alert alert-success text-center">
                    {{ session('message') }}
                </div>
            </div>
        @endif

        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('gerer-utilisateur', 'create'))

                    <a href="{{ route("createUtilisateur") }}" class="btn btn-primary float-right" >

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un utilisateur
                    </a>
                @endif

            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card">

                    {{-- <div class="card-close">
                        <div class="dropdown">
                            <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                            <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                    </div> --}}

                    <div class="card-header d-flex__ align-items-center">
                        <div class="row ">

                            <div class="col-12 table-responsive">

                                <table class="table table-striped table-condensed table-bordered mx-auto table-sm"  id="table-accord">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="" >Nom de l'utilisateur</th>
                                            <th class="" >Email</th>
                                            <th class="" >Rôle(s)</th>
                                            <th>Ajouter un rôle</th>
                                            <th>Gestion de compte</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_users as $object=> $user)
                                            <tr>

                                                <td>
                                                    <i class="fa {{ $user->active ? "fa-check bg-green" : "fa-times bg-danger text-white" }}"></i>
                                                </td>
                                                <td>

                                                    <div class="row">

                                                        <div class="col-9">

                                                            <a href="#" class="btn-modifier-user-name" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}">
                                                                {{ ucfirst($user->name) }}
                                                            </a>
                                                        </div>


                                                            @if(Auth::user()->hasPermission("gerer-utilisateur","edit"))

                                                            <div class="col-3">
                                                                <a href="#" class="btn btn-outline-success pull-right btn-sm btn-modifier-user-name" data-toggle="tooltip" title="Modifier le nom de cet utilisateur" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}" style="font-size: 0.8em"  >
                                                                    <i class="fa fa-edit">&nbsp</i>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>



                                                </td>
                                                <td>
                                                    <a href="mailto:{{ $user->email }}?subject=Au sujet de la plateforme DCUS&body=Vous voudrez bien contacter l'administrateur pour quelques détails">
                                                        {{ $user->email }}
                                                    </a>
                                                </td>

                                                <td>
                                                    <ul class="list-unstyled">

                                                        @forelse ($user->roles as $role)
                                                                <li class="mt-2 w-100">
                                                                    <div class="row">

                                                                        <div class="col-9">

                                                                            <a href="{{ route("createUserRightsForm",["intitule_role"=> $role->name]) }}">
                                                                                {{ ucfirst($role->name) }}
                                                                            </a>
                                                                        </div>


                                                                            @if(Auth::user()->hasPermission("gerer-utilisateur","edit"))

                                                                            <div class="col-3">
                                                                                <a href="#" class="btn btn-outline-danger pull-right btn-sm btn-retirer-droit" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}" data-role="{{ $role->id }}" data-role-name="{{ ucfirst($role->name) }}" style="font-size: 0.8em"  >
                                                                                    <i class="fa fa-trash">&nbsp</i>
                                                                                </a>
                                                                            </div>
                                                                        @endif
                                                                    </div>

                                                                </li>
                                                        @empty

                                                        @endforelse
                                                    </ul>

                                                </td>
                                                <td>
                                                    @if(Auth::user()->hasPermission("gerer-utilisateur","edit"))

                                                        <a href="#" class="btn btn-outline-primary mt-2 pull-right btn-attribuer-role btn-sm" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}" style="font-size: 0.8em">
                                                            <i class="fa fa-plus-circle">&nbsp;</i>
                                                        </a>
                                                    @endif
                                                </td>

                                                <td>

                                                    @if(Auth::user()->hasPermission("gerer-utilisateur","delete"))

                                                        <a href="#" class="btn btn-outline-warning mt-2  btn-activer-desactiver-compte btn-sm" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}" style="font-size: 0.8em">
                                                            <i class="fa fa-edit">&nbsp;</i>
                                                            {{ $user->active ? "Désactiver" : "Activer" }}
                                                        </a>

                                                        &nbsp;
                                                        <a href="#" class="btn btn-outline-danger mt-2 pull-right btn-supprimer-compte btn-sm" data-toggle="tooltip" title="Supprimer ce compte" data-user="{{ $user->id }}" data-user-name="{{ $user->name }}" style="font-size: 0.8em">
                                                            <i class="fa fa-trash">&nbsp;</i>
                                                        </a>

                                                    @endif
                                                </td>


                                            </tr>
                                        @empty

                                        @endforelse
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th class="" >Nom de l'utilisateur</th>
                                            <th class="" >Email</th>
                                            <th class="" >Rôle(s)</th>
                                            <th>Ajouter un rôle</th>
                                            <th>Gestion de compte</th>
                                        </tr>

                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
