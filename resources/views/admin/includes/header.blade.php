<header class="header">
    <nav class="navbar">
      <!-- Search Box-->
      <div class="search-box">
        <button class="dismiss"><i class="icon-close"></i></button>
        <form id="searchForm" action="#" role="search">
          <input type="search" placeholder="What are you looking for..." class="form-control">
        </form>
      </div>
      <div class="container-fluid">
        <div class="navbar-holder d-flex align-items-center justify-content-between">
          <!-- Navbar Header-->
          <div class="navbar-header">
            <!-- Navbar Brand --><a href="{{ route("dashboard") }}" class="navbar-brand d-none d-sm-inline-block">
              
                            <img src="{{ asset('storage/assets/img/logocus.png') }}" alt="" height="50px">
                        </a>
            <!-- Toggle Button--><a id="toggle-btn" href="#" class="menu-btn active"><span></span><span></span><span></span></a>
          </div>
          <!-- Navbar Menu -->
          <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
            <!-- Search-->
            <li class="nav-item d-flex align-items-center"><a id="search" href="#"><i class="icon-search"></i></a></li>

            <li class="nav-item d-flex align-items-center ml-4">
              <a href="{{ route('profile.show') }}" class="nav-link py-1 rounded-sm">
                <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span><i class="fa fa-user-circle">&nbsp;</i></a>
            </li>

            <li class="nav-item ml-4 ">
              <a href="{{route("logout")}}"  class="nav-link logout py-1 rounded-sm" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();">
                <span class="d-none d-sm-inline">Déconnexion</span><i class="fa fa-sign-out"></i></a>


                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>