<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>DCUS PANEL LOGIN</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="all,follow">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/bootstrap/css/bootstrap.min.css")}}">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/font-awesome/css/font-awesome.min.css")}}">
    <!-- Fontastic Custom icon font-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/fontastic.css")}}">
    <!-- Google fonts - Poppins -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,700">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/style.default.css")}}" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/custom.css")}}">
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{ asset("storage/vendor/img/favicon.ico")}}">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
  </head>
  <body>
    <div class="page login-page">
      <div class="container d-flex align-items-center">
        <div class="form-holder has-shadow">
          <div class="row">
            <!-- Logo & Information Panel-->
            <div class="col-lg-6">
              <div class="info d-flex align-items-center">
                <div class="content px-4">
                <div class="col-md-6 px-1 pb-2">
                 <a href="{{ url("/") }}" class="logo mr-auto">
                            <img src="{{ asset('storage/assets/img/logocus.png') }}" alt="" class="img-fluid">
                        </a>
                </div>
                  <div class="logo">
                  
                    <h1>DCUS LOGIN</h1>
                  </div>
                  <p>
                    Veuillez vous connecter pour avoir accès au backend.
                  </p>
                </div>
              </div>
            </div>
            <!-- Form Panel    -->
            <div class="col-lg-6 bg-white">
              <div class="form d-flex align-items-center">
                <div class="content">
                  <form method="post" class="form-validate" action="{{ route('login') }}">

                    @csrf

                    <div class="form-group">
                      <input id="login-username" type="text"  name="email" required data-msg="Veuillez entrer votre email or téléphone" value="{{ old('login') }}" class="input-material @error("login") is-invalid @enderror" required autofocus>
                      <label for="login-username" class="label-material">Email ou Numéro de téléphone</label>

                      @error('login')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="form-group">
                      <input id="login-password" type="password" name="password" required data-msg="Veuillez entrer votre mot de passe" equired autocomplete="current-password" class="input-material @error('password') is-invalid @enderror">
                      <label for="login-password" class="label-material">Password</label>

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>




                    <div class="form-group mt-4">
                      <label for="remember_me" class="flex items-center">
                          <input id="remember_me" type="checkbox" class="form-checkbox" name="remember">
                          <span class="ml-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</span>
                      </label>
                  </div>

                    <button type="submit" id="login" class="btn btn-primary">Se connecter</button>
                    <!-- This should be submit button but I replaced it with <a> for demo purposes-->
                  </form>

                  @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-pass">Mot de passe oublié ?</a><br><small>Vous n'avez pas de compte ? </small>
                @endif
                  <a href="#" class="signup">Contacter l'administrateur </a>
                  {{-- <a href="{{ route("register") }}" class="signup">Créer un compte</a> --}}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="copyrights text-center">
        {{-- <p>Design by <a href="https://bootstrapious.com/p/admin-template" class="external">Bootstrapious</a> --}}
          <!-- Please do not remove the backlink to us unless you support further theme's development at https://bootstrapious.com/donate. It is part of the license conditions. Thank you for understanding :)-->
        </p>
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset("storage/vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/popper.js/umd/popper.min.js")}}"> </script>
    <script src="{{ asset("storage/vendor/bootstrap/js/bootstrap.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/jquery.cookie/jquery.cookie.js")}}"> </script>
    <script src="{{ asset("storage/vendor/chart.js/Chart.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/jquery-validation/jquery.validate.min.js")}}"></script>
    <!-- Main File-->
    <script src="{{ asset("storage/vendor/js/front.js")}}"></script>
  </body>
</html>
