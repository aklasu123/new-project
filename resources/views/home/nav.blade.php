<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Coding Blog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="{{route('homepage')}}">Home</a>
            </li>
            
           

            @if (Route::has('login'))

              @auth

              <li> <x-app-layout>
                </x-app-layout></li>


               @else
            <li class="nav-item">
              <a class="nav-link" href="{{route('login')}}">Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('register')}}">Register</a>
            </li>

            @endauth

			   @endif
          </ul>
          <form class="d-flex" action="/results" method="GET" role="search">
            <div class="input-group">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="query"><span class="input-group-btn">
            <button class="btn btn-outline-success" type="submit">Search</button>
           </div>
          </form>
        </div>
      </div>
    </nav>