<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>DCUS -- Vérification en deux étapes</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="all,follow">
    <link rel="stylesheet" href="{{ asset("storage/vendor/bootstrap/css/bootstrap.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/vendor/font-awesome/css/font-awesome.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/fontastic.css")}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,700">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/style.default.css")}}" id="theme-stylesheet">
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/custom.css")}}">
    <link rel="shortcut icon" href="{{ asset("storage/vendor/img/favicon.ico")}}">
  </head>
  <body>
    <div class="page login-page">
      <div class="container d-flex align-items-center">
        <div class="form-holder has-shadow">
          <div class="row">
            <div class="col-lg-6">
              <div class="info d-flex align-items-center">
                <div class="content px-4">
                  <div class="col-md-6 px-1 pb-2">
                    <a href="{{ url('/') }}" class="logo mr-auto">
                      <img src="{{ asset('storage/assets/img/logocus.png') }}" alt="" class="img-fluid">
                    </a>
                  </div>
                  <div class="logo">
                    <h1>Vérification en deux étapes</h1>
                  </div>
                  <p id="two-factor-intro-code">
                    Merci de confirmer l'accès à votre compte en saisissant le code fourni par votre application d'authentification.
                  </p>
                  <p id="two-factor-intro-recovery" style="display:none">
                    Merci de confirmer l'accès à votre compte en saisissant l'un de vos codes de récupération.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-6 bg-white">
              <div class="form d-flex align-items-center">
                <div class="content w-100">

                  <form method="POST" class="form-validate" action="{{ route('two-factor.login') }}">
                    @csrf

                    <div class="form-group" id="two-factor-code-group">
                      <input id="code" type="text" inputmode="numeric" name="code" autocomplete="one-time-code" class="input-material @error('code') is-invalid @enderror" autofocus>
                      <label for="code" class="label-material">Code d'authentification</label>

                      @error('code')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="form-group" id="two-factor-recovery-group" style="display:none">
                      <input id="recovery_code" type="text" name="recovery_code" autocomplete="one-time-code" class="input-material @error('recovery_code') is-invalid @enderror">
                      <label for="recovery_code" class="label-material">Code de récupération</label>

                      @error('recovery_code')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <button type="button" id="two-factor-toggle" class="btn btn-link px-0">Utiliser un code de récupération</button>
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.getElementById('two-factor-toggle').addEventListener('click', function () {
        var usingRecovery = document.getElementById('two-factor-recovery-group').style.display !== 'none';

        document.getElementById('two-factor-code-group').style.display = usingRecovery ? '' : 'none';
        document.getElementById('two-factor-recovery-group').style.display = usingRecovery ? 'none' : '';
        document.getElementById('two-factor-intro-code').style.display = usingRecovery ? '' : 'none';
        document.getElementById('two-factor-intro-recovery').style.display = usingRecovery ? 'none' : '';
        this.textContent = usingRecovery ? 'Utiliser un code de récupération' : 'Utiliser un code d\'authentification';

        (usingRecovery ? document.getElementById('code') : document.getElementById('recovery_code')).focus();
      });
    </script>
    <script src="{{ asset("storage/vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/popper.js/umd/popper.min.js")}}"> </script>
    <script src="{{ asset("storage/vendor/bootstrap/js/bootstrap.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/js/front.js")}}"></script>
  </body>
</html>
