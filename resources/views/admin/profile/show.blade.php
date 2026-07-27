@extends('admin.index')

@section('content')

<section class="section-bg">

    <div class="container-fluid">

        @if (session('status'))
            <div class="row mb-2">
                <div class="col-12 alert alert-success text-center">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="h5">Mes informations</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('user-profile-information.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="name">Nom complet</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror">
                                @error('name', 'updateProfileInformation')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Adresse email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email', 'updateProfileInformation') is-invalid @enderror">
                                @error('email', 'updateProfileInformation')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="telephone">Téléphone</label>
                                <input id="telephone" type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}" class="form-control @error('telephone', 'updateProfileInformation') is-invalid @enderror">
                                @error('telephone', 'updateProfileInformation')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save">&nbsp;</i> Enregistrer
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="h5">Changer de mot de passe</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('user-password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="current_password">Mot de passe actuel</label>
                                <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                                @error('current_password', 'updatePassword')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Nouveau mot de passe</label>
                                <input id="password" type="password" name="password" autocomplete="new-password" class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                                @error('password', 'updatePassword')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save">&nbsp;</i> Changer le mot de passe
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="h5">Authentification à deux facteurs (2FA)</h3>
                    </div>
                    <div class="card-body">

                        @if (! $twoFactorEnabled)
                            <p class="text-muted">La 2FA n'est pas activée sur ce compte.</p>

                            <form method="POST" action="{{ route('two-factor.enable') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-shield">&nbsp;</i> Activer la 2FA
                                </button>
                            </form>
                        @elseif (! $twoFactorConfirmed)
                            <p>
                                Scannez ce QR code avec votre application d'authentification (Google Authenticator, Authy...),
                                puis saisissez le code généré pour confirmer l'activation.
                            </p>

                            <div id="two-factor-qr-code" class="mb-3"></div>

                            <form method="POST" action="{{ route('two-factor.confirm') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="code">Code de vérification</label>
                                    <input id="code" type="text" inputmode="numeric" name="code" autocomplete="one-time-code" class="form-control @error('code') is-invalid @enderror" autofocus>
                                    @error('code')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Confirmer l'activation</button>
                            </form>

                            <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Annuler</button>
                            </form>
                        @else
                            <p class="text-success">
                                <i class="fa fa-check-circle">&nbsp;</i> La 2FA est activée sur ce compte.
                            </p>

                            <button type="button" class="btn btn-outline-secondary mb-3" id="btn-show-recovery-codes">
                                Afficher mes codes de récupération
                            </button>

                            <div id="two-factor-recovery-codes" class="mb-3"></div>

                            <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">Régénérer les codes de récupération</button>
                            </form>

                            <form method="POST" action="{{ route('two-factor.disable') }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Désactiver la 2FA</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('js')
<script>
    (function () {
        var qrContainer = document.getElementById('two-factor-qr-code');

        if (qrContainer) {
            fetch("{{ route('two-factor.qr-code') }}", {headers: {'Accept': 'application/json'}})
                .then(function (response) { return response.json(); })
                .then(function (data) { qrContainer.innerHTML = data.svg; });
        }

        var showCodesBtn = document.getElementById('btn-show-recovery-codes');

        if (showCodesBtn) {
            showCodesBtn.addEventListener('click', function () {
                fetch("{{ route('two-factor.recovery-codes') }}", {headers: {'Accept': 'application/json'}})
                    .then(function (response) { return response.json(); })
                    .then(function (codes) {
                        var list = document.createElement('ul');
                        codes.forEach(function (code) {
                            var li = document.createElement('li');
                            li.textContent = code;
                            list.appendChild(li);
                        });
                        var container = document.getElementById('two-factor-recovery-codes');
                        container.innerHTML = '';
                        container.appendChild(list);
                    });
            });
        }
    })();
</script>
@endsection
