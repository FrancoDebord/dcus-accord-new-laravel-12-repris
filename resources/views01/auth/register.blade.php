<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>DCUS Accord de coopération --Register</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="all,follow">
    <meta name="app_url" content="{{ env("APP_URL","http://127.0.0.1:8000/") }}">

    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/bootstrap/css/bootstrap.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/assets/bootstrap_select/css/bootstrap-select.min.css")}}">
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
<<<<<<< HEAD
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/custom.css")}}">
=======
    {{-- <link rel="stylesheet" href="{{ asset("storage/vendor/css/custom.css")}}"> --}}
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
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
                <div class="content">
                  <div class="logo">
                    <h1>DCUS Créer compte</h1>
                  </div>
                  <p>
                    Créer un compte vous donne accès à la partie backend.
                  </p>
                </div>
              </div>
            </div>
            <!-- Form Panel    -->
            <div class="col-lg-6 bg-white">
              <div class="form d-flex align-items-center" >
                <div class="content w-100" >
                  <form class=" form-validate   " method="POST" action="{{ route('register') }}">

                      @csrf
                    <div class="form-group">
                      <input id="register-username" type="text" name="name" required data-msg="Veuillez entrer votre nom complet" value="{{ old("name") }}" class="input-material @error("name") is-invalid @enderror ">
                      <label for="register-username" class="label-material">Votre nom complet</label>

                      @error('name')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                    </div>


                    <div class="form-group">

                      <input id="register-email" type="email" name="email" required data-msg="Votre adresse mail" value="{{ old("email") }}" class="input-material @error('email') is-invalid @enderror">
                      <label for="register-email" class="label-material">Adresse Email      </label>

                      @error('email')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>

                    <div class="form-group">

                      <input id="register-phone" type="tel" name="telephone" required data-msg="Votre numéro de téléphone" value="{{ old("telephone") }}" class="input-material @error('telephone') is-invalid @enderror">
                      <label for="register-phone" class="label-material">Numéro de téléphone      </label>

                      @error('telephone')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>

                    <div class="form-group">

<<<<<<< HEAD
                        <label for="universite_id_creation_compte" class="label-material">Sélectionner votre/vos Université (s) / institution (s)   </label>
                        <select name="universite_id[]" id="universite_id_creation_compte" data-live-search="true" class='form-control input-material @error("universite_id") is-invalid @enderror selectpicker show-tick form-control '  multiple required data-msg="Veuillez sélectionner votre université dans la liste" >
=======
                        <label for="universite_id_creation_compte" class="label-material">Sélectionner le profil utilisateur   </label>
                        <select name="profils_utilisateurs[]" id="profils_utilisateurs_creation_compte" data-live-search="true" class='form-control input-material @error("profils_utilisateurs") is-invalid @enderror selectpicker show-tick form-control '  multiple  data-msg="Veuillez sélectionner le ou les profils utilisateurs" >
                            <option value="">Sélectionner le profil utilisateur</option>

                            @forelse ($all_profils_utilisateurs as $profil)

                                @php
                                    $selected = in_array($profil->id,old("profils_utilisateurs")??[])?"selected":"";
                                @endphp
                                <option value="{{ $profil->id }}" {{ $selected }}>{{ ucfirst($profil->name) }}</option>
                            @empty

                            @endforelse
                        </select>

                      @error('profils_utilisateurs')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>
                    <div class="form-group">

                        <label for="universite_id_creation_compte" class="label-material">Sélectionner votre/vos Université (s) / institution (s)   </label>
                        <select name="universite_id[]" id="universite_id_creation_compte" data-live-search="true" class='form-control input-material @error("universite_id") is-invalid @enderror selectpicker show-tick form-control '  multiple  data-msg="Veuillez sélectionner votre université dans la liste" >
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
                            <option value="">Sélectionner votre université</option>

                            @forelse ($all_partenaires_beninois as $universite)

                                @php
<<<<<<< HEAD
                                    $selected = $universite->id == old("universite_id")?"selected":"";
=======
                                    $selected = in_array($universite->id,old("universite_id")??[])?"selected":"";
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
                                @endphp
                                <option value="{{ $universite->id }}" {{ $selected }}>{{ $universite->intitule }}</option>
                            @empty

                            @endforelse
                        </select>

                      @error('universite_id')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>

                    <div class="form-group">

                        <label for="structure_affiliee_id_creation_compte" class="label-material">Sélectionner votre école ou institut ou structure affiliée    </label>
<<<<<<< HEAD
                        <select name="structure_affiliee_id[]" id="structure_affiliee_id_creation_compte" data-live-search="true" multiple class=' selectpicker show-tick form-control form-control input-material @error("universite_id") is-invalid @enderror ' required data-msg="Veuillez sélectionner votre université dans la liste" >
=======
                        <select name="structure_affiliee_id[]" id="structure_affiliee_id_creation_compte" data-live-search="true" multiple class=' selectpicker show-tick form-control form-control input-material @error("universite_id") is-invalid @enderror '  data-msg="Veuillez sélectionner votre université dans la liste" >
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
                            <option value="">Sélectionner </option>

                            @forelse (session()->get("list_structures_affiliees")??[] as $structure_affiliee)

                                @php
                                    $selected = $structure_affiliee->id == old("structure_affiliee_id")?"selected":"";
                                @endphp
                                <option value="{{ $structure_affiliee->id }}" {{ $selected }}>{{ $structure_affiliee->nom_structure }}</option>
                            @empty

                            @endforelse
                        </select>

                      @error('structure_affiliee_id')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>


                    <div class="form-group">
                      <input id="register-password" type="password" name="password" required data-msg="Votre mot de passe" class="input-material @error("password") is-invalid @enderror">
                      <label for="register-password" class="label-material">Mot de passe </label>

                      @error('password')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror

                    </div>

                    <div class="form-group">
                      <input id="password_confirmation" type="password" name="password_confirmation" required data-msg="Confirmer mot de passe"  class="input-material @error('password_confirmation') is-invalid @enderror">
                      <label for="password_confirmation" class="label-material">Confirmer mot de passe</label>

                        @error('password_confirmation')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

<<<<<<< HEAD
=======
                    <div class="form-group">
                      <label for="active" class="text-primary ">Activer/Désactiver ce compte</label>
                      <input id="active" type="checkbox" name="active" required data-msg="Activer/Désactiver ce compte"  class="  @error('active') is-invalid @enderror">

                        @error('active')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c

                    <div class="form-group">
                      <button id="regidter" type="submit" name="registerSubmit" class="btn btn-primary">Créer un compte</button>
                    </div>
<<<<<<< HEAD
                  </form><small>Vous avez déjà un compte,  </small><a href="{{ route("login") }}" class="signup">Connectez-vous </a>
=======
                  </form>
                  {{-- <small>Vous avez déjà un compte,  </small><a href="{{ route("login") }}" class="signup">Connectez-vous </a> --}}
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
<<<<<<< HEAD
      <div class="copyrights text-center">
        <p>Design by <a href="https://bootstrapious.com" class="external">Bootstrapious</a>
          <!-- Please do not remove the backlink to us unless you support further theme's development at https://bootstrapious.com/donate. It is part of the license conditions. Thank you for understanding :)-->
        </p>
      </div>
=======
      {{-- <div class="copyrights text-center">
        <p>Design by <a href="https://bootstrapious.com" class="external">Bootstrapious</a>
          <!-- Please do not remove the backlink to us unless you support further theme's development at https://bootstrapious.com/donate. It is part of the license conditions. Thank you for understanding :)-->
        </p>
      </div> --}}
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset("storage/vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/popper.js/umd/popper.min.js")}}"> </script>
    <script src="{{ asset("storage/vendor/bootstrap/js/bootstrap.min.js")}}"></script>
    <script src="{{ asset("storage/assets/bootstrap_select/js/bootstrap-select.min.js")}}"></script>
    <script src="{{ asset("storage/assets/bootstrap_select/js/i18n/defaults-fr_FR.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/jquery.cookie/jquery.cookie.js")}}"> </script>
    <script src="{{ asset("storage/vendor/chart.js/Chart.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/jquery-validation/jquery.validate.min.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_creation_compte.js")}}"></script>

    <!-- Main File-->
    <script src="{{ asset("storage/vendor/js/front.js")}}"></script>
  </body>
</html>
