@extends('admin.index')


@section('header-title')
Gestion des besoins des Universités
@endsection

@section('content')

<section class="dashboard-header">

    <div class="container-fluid">

        <div class="row mtop-40 mb-2 ">

            <div class="col-12 ">

                <a href="{{ route("besoinUniv.create") }}" class="btn btn-primary float-right">

                        <i class="fa fa-user-plus">&nbsp;</i> Ajouter les besoins
                </a>
            </div>
        </div>

        <div class="card-header d-flex_ align-items-center has-shadow">
            <h3 class="h4">Liste des besoins des universités</h3>
        </div>
          <div class="card-body bg-white has-shadow">
            <div class="table-responsive">
              <table class="table table-striped table-sm ">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Demandeur</th>
                    <th>Domaine Formation</th>
                    <th>Domaine Recherche</th>
                    <th>Domaine NTIC</th>
                    <th nowrap class="text-center">Actions</th>
                    {{-- <th>Autres Universités Béninoises</th>
                    <th>Universités Africaines</th>
                    <th>Universités Américaines</th>
                    <th>Universités Européènnes</th>
                    <th>Universités Japonnaises</th>
                    <th>Universités chinoises</th>
                    <th>autres Universités asiatiques</th>
                    <th>Institutions non universitaires</th>
                    <th>Civilité</th>
                    <th>Civilité</th>
                    <th>Civilité</th>
                    <th>Civilité</th> --}}

                  </tr>
                </thead>
                <tbody>


                    @forelse ($list_besoinUniv as $besoinuniv)
                    <tr class="ligne-tableau-besoinuniv" data-id-besoinuniv="{{ $besoinuniv->id }}">
                        <th scope="row">{{ $besoinuniv->id }}</th>
                        <td>{{ $besoinuniv->partenaire->sigle }}</td>
                        <td>{{ $besoinuniv->domaine_formation}}</td>
                        <td>{{ $besoinuniv->domaine_recherche}}</td>
                        <td>{{ $besoinuniv->domaine_ntic}}</td>

                         <td nowrap class="text-center">
                             <a href="{{ route("besoinUniv.edit",$besoinuniv->id) }}" class="btn bg-orange " data-toggle="tooltip" title="Modifier cet besoin">
                                 <i class="fa fa-edit"></i>
                             </a>
                             <a href="#" class="btn bg-red btn-supprimer-besoinuniv" data-id-besoinuniv="{{ $besoinuniv->id }}" data-toggle="tooltip" title="Supprimer cet besoin">
                                 <i class="fa fa-trash"></i>
                             </a>
                             <a href="{{ route("besoinUniv.show",$besoinuniv->id) }}" class="btn bg-green " data-toggle="tooltip" title="Visualiser les besoins">
                                 <i class="fa fa-eye"></i>
                             </a>
                         </td>
                      </tr>
                    @empty


                    @endforelse
                    {{-- {{ $list_participant->links() }} --}}
                </tbody>
              </table>
            </div>
          </div>

    </div>
</section>

@endsection

