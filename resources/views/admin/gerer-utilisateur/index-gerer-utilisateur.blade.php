@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('gerer-utilisateur', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="create-role">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouveau rôle
                    </a>
                @endif

            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-close">
                        <div class="dropdown">
                            <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                            <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                    </div>

                    <div class="card-header d-flex_ align-items-center">
                        <div class="row">

                            <div class="col-12 ">

                                <div class="table-responsive">

                                    <table class="table table-striped table-condensed table-bordered mw-100 "  id="table-accord">
                                        <thead>
                                            <tr>
                                                <th class="" >Les Ressources/Les Rôles</th>
                                                @forelse ($all_roles as $role)

                                                    <th colspan="">{{ ucfirst($role->name) }}</th>
                                                @empty

                                                @endforelse
                                            </tr>

                                        </thead>

                                        <tbody>

                                            @forelse ($tab_roles_permissions as $object=> $roles_permissions)
                                                <tr>
                                                    <td>{{ ucfirst($object) }}</td>


                                                    @forelse ($roles_permissions as $role=> $operations)

                                                        <td>{{ $operations }}</td>

                                                    @empty

                                                    @endforelse
                                                </tr>
                                            @empty

                                            @endforelse
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th class="" >Les Ressources/Les Rôles</th>
                                                @forelse ($all_roles as $role)

                                                    <th colspan="">{{ ucfirst($role->name) }}</th>
                                                @empty

                                                @endforelse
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
    </div>
</section>
@endsection
