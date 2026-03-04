      <header class="header-nav-center header_ch_left active-lightgreen" id="myNavbar">
        <div class="container">
          <!-- navbar -->
          <nav class="navbar navbar-expand-lg navbar-light px-sm-0">
            <a class="navbar-brand" href="{{route('accueil') }}">
              <img class="logo" src="{{ URL::asset('assets/img/logo1.png') }}" alt="logo" />
            </a>

            <button class="navbar-toggler menu ripplemenu" type="button" data-toggle="collapse"
              data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
              aria-label="Toggle navigation">
              <svg viewBox="0 0 64 48">
                <path d="M19,15 L45,15 C70,15 58,-2 49.0177126,7 L19,37"></path>
                <path d="M19,24 L45,24 C61.2371586,24 57,49 41,33 L32,24"></path>
                <path d="M45,33 L19,33 C-8,33 6,-2 22,14 L45,37"></path>
              </svg>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav mr-auto nav-pills">
                <li class="nav-item">
                  <a class="nav-link" href="#News">Accueil</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#Stories">Modèles CV</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="#Stories">Contact</a>
                </li>

              </ul>
              @guest
                <div class="nav_account btn_demo3">
                  <a href="{{ route('getConnexion',['login']) }}" class="btn btn_sm_primary border-0 sweep_letter sweep_top bg-lightgreen c-white rounded-pill">
                    <div class="inside_item">
                      <span data-hover="Go 👋"> connexion </span>
                    </div>
                  </a>
                </div>
              @endguest
              @auth
                 <div class="nav_account btn_demo3">

                  <a href="{{ route('accueil.compte') }}" class="btn btn_sm_primary border-0 sweep_letter sweep_top bg-lightgreen c-white rounded-pill">
                    <div class="inside_item">
                      <span>{{ Auth::user()->pseudo }}</span>
                    </div>
                  </a>
                </div>
              @endauth

            </div>
          </nav>
          <!-- End Navbar -->
        </div>
        <!-- end container -->
      </header>
      <!-- End header -->
