<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>DCUS -- Réinitialiser le mot de passe</title>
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
                    <h1>Réinitialiser le mot de passe</h1>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6 bg-white">
              <div class="form d-flex align-items-center">
                <div class="content w-100">

                  <form method="POST" class="form-validate" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="form-group">
                      <input id="email" type="email" name="email" required value="{{ old('email', $request->email) }}" class="input-material @error('email') is-invalid @enderror" autofocus>
                      <label for="email" class="label-material">Adresse Email</label>

                      @error('email')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="form-group">
                      <input id="password" type="password" name="password" required autocomplete="new-password" class="input-material @error('password') is-invalid @enderror">
                      <label for="password" class="label-material">Nouveau mot de passe</label>

                      @error('password')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="form-group">
                      <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-material">
                      <label for="password_confirmation" class="label-material">Confirmer le mot de passe</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Réinitialiser le mot de passe</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="{{ asset("storage/vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/popper.js/umd/popper.min.js")}}"> </script>
    <script src="{{ asset("storage/vendor/bootstrap/js/bootstrap.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/js/front.js")}}"></script>
  </body>
</html>
