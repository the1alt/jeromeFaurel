  <header class="navbar navbar-fixed-top ">
    <div class="navbar navbar-shadow">
      {{-- <div class="navbar-branding" > --}}
        <!-- Branding Image -->
        <img class="nav-logo {{ Route::currentRouteName() === 'welcome' ? 'hidden' : '' }}" src="{{asset('assets/img/logos/logo.png')}}" alt="Jérôme FAUREL">
        <a class="nav-brand " href="{{ url('/') }}">
          Jérôme FAUREL <br>
          <span style="color:#FF8819;">
          Ingénieur du son
          </span>
        </a>
      {{-- </div> --}}
      <div id="btn-menu" class="closed" style="color:black">
        <i class="fa fa-bars"></i>
      </div>
      <ul class="nav navbar-nav navbar-right">
        <div class="flex">
          <li>
            <a href="/" class="{{ Route::currentRouteName() === 'welcome' ? 'active' : '' }}" >HOME</a>
          </li>
          <li>
            <a href="/work/longs-metrages"  class="{{ strpos(Route::currentRouteName(), 'work') === 0 ? 'active' : '' }}" >WORK</a>
          </li>
          <li>
            <a href="/photos"  class="{{ strpos(Route::currentRouteName(), 'photos') === 0 ? 'active' : '' }}" >PHOTOS</a>
          </li>
          <li>
            <a href="/about"  class="{{ Route::currentRouteName() === 'about' ? 'active' : '' }}" >ABOUT</a>
          </li>
          <li>
            <a href="/contact"  class="{{ Route::currentRouteName() === 'contact' ? 'active' : '' }}" >CONTACT</a>
          </li>
        </div>
      </ul>
    </div>
    @section('subnav')
    @show

</header>
