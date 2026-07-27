@extends('admin.index')


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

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
                    <a href="{{ route('listUtilisateur') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Créer un compte utilisateur</h3>
                        </div>

                        <div class="row p-3">
                            <form action="{{ route('storeUtilisateur') }}" method="POST" class="col-12">
                                @csrf

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="name">Nom complet</label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                                        @error('name')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="email">Adresse email</label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                                        @error('email')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="telephone">Téléphone</label>
                                        <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" class="form-control @error('telephone') is-invalid @enderror">
                                        @error('telephone')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="role_id">Rôle (optionnel, attribuable plus tard)</label>
                                        <select name="role_id" id="role_id" class="form-control @error('role_id') is-invalid @enderror">
                                            <option value="">-- Aucun rôle pour le moment --</option>
                                            @forelse ($all_roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                        @error('role_id')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="password">Mot de passe initial</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                                        @error('password')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group">
                                        <label for="password_confirmation">Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                                    </div>

                                    <div class="col-12 form-group mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save">&nbsp;</i> Créer le compte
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
