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

                    <a href="{{ route('index_gerer_utilisateur') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a
                                        href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a
                                        href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Fixer les droits pour le rôle : {{ $user_role_name }}</h3>
                        </div>


                        <div class="row p-3">

                            <form action="{{ route('sauvegarderDroitsUtilisateur') }}" method="GET" class="col-12"
                                id="form-user-rights">

                                @csrf

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="role">Choisissez un rôle</label>

                                        <select name="intitule_role" id="intitule_role_form" class="form-control">
                                            <option value="">--Sélectionner un rôle--</option>

                                            @forelse ($all_roles as $role)
                                                <option value="{{ ucfirst($role->name) }}"
                                                    {{ ucfirst($role->name) == $user_role_name ? 'selected' : '' }}>
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped table-condensed table-bordered table-sm"
                                            id="table-accord2">
                                            <thead>
                                                <tr>
                                                    <th>Les Ressources / Les Droits</th>
                                                    <th>Lecture</th>
                                                    <th>Création</th>
                                                    <th>Edition</th>
                                                    <th>Suppression</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <tr>
                                                    <td>#</td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_lecture"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_creation"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_edition"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_suppression"
                                                            type="button">Cocher tout</button>
                                                    </td>

                                                </tr>
                                                @forelse ($permissions_role as $object_definition=> $tab_operations)
                                                    @php
                                                        $tab_obj_et_definition = explode('#', $object_definition);
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $tab_obj_et_definition[1] }}</td>
                                                        {{-- <input type="hidden" name="object[]" value="{{ $tab_obj_et_definition[0] }}">
                                                        <input type="hidden" name="permission_id[]" value="{{ $permission->id }}"> --}}

                                                        @php

                                                            $operations_permissions_session = [];

                                                            if (session()->has('tab_rights_role') && array_key_exists($tab_obj_et_definition[0], session()->get('tab_rights_role'))) {
                                                                $operations_permissions_session = session()->get('tab_rights_role')[$tab_obj_et_definition[0]];
                                                            }

                                                        @endphp

                                                        <td class="text-center">
                                                            <input type="checkbox" class="right-checkbox lecture-checkbox"
                                                                data-role="{{ $user_role_name }}" data-right="read"
                                                                data-object-definition="{{ $tab_obj_et_definition[1] }}"
                                                                name="{{ $tab_obj_et_definition[0] }}#read"
                                                                data-object="{{ $tab_obj_et_definition[0] }}"
                                                                {{ in_array('read', $tab_operations) ? 'checked' : (in_array('read', $operations_permissions_session) ? 'checked' : '') }}>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="checkbox" class="right-checkbox creation-checkbox"
                                                                data-role="{{ $user_role_name }}" data-right="create"
                                                                data-object-definition="{{ $tab_obj_et_definition[1] }}"
                                                                name="{{ $tab_obj_et_definition[0] }}#create"
                                                                data-object="{{ $tab_obj_et_definition[0] }}"
                                                                {{ in_array('create', $tab_operations) ? 'checked' : (in_array('create', $operations_permissions_session) ? 'checked' : '') }}>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="checkbox" class="right-checkbox edition-checkbox"
                                                                data-role="{{ $user_role_name }}" data-right="edit"
                                                                data-object-definition="{{ $tab_obj_et_definition[1] }}"
                                                                name="{{ $tab_obj_et_definition[0] }}#edit"
                                                                data-object="{{ $tab_obj_et_definition[0] }}"
                                                                {{ in_array('edit', $tab_operations) ? 'checked' : (in_array('edit', $operations_permissions_session) ? 'checked' : '') }}>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="checkbox"
                                                                class="right-checkbox suppression-checkbox"
                                                                data-role="{{ $user_role_name }}" data-right="delete"
                                                                data-object-definition="{{ $tab_obj_et_definition[1] }}"
                                                                data-object="{{ $tab_obj_et_definition[0] }}"
                                                                name="{{ $tab_obj_et_definition[0] }}#delete"
                                                                {{ in_array('delete', $tab_operations) ? 'checked' : (in_array('delete', $operations_permissions_session) ? 'checked' : '') }}>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse

                                                <tr>
                                                    <td>#</td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_lecture"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_creation"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_edition"
                                                            type="button">Cocher tout</button>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-default activer_desactiver_btn_suppression"
                                                            type="button">Cocher tout</button>
                                                    </td>


                                                </tr>
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Les Ressources / Les Droits</th>
                                                    <th>Lecture</th>
                                                    <th>Création</th>
                                                    <th>Edition</th>
                                                    <th>Suppression</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-12 col-sm-6 form-group mt-3">

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save">&nbsp;</i>
                                            Sauvegarder les droits
                                        </button>

                                        <button type="button" class="btn btn-danger" id="reinitialiser_droits">
                                            <i class="fa fa-erase">&nbsp;</i>
                                            Réinitialiser
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
