<div class="main-header">
    <div class="logo-header">
        <a href="{{ route('dashboard') }}" class="logo"><img src="{{ asset('storage/assets/img/courrier.png') }}" alt="Logo" width="100" height="50"></a>
        <button id="toggleSidebar" class="navbar-toggler sidenav-toggler ms-auto" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        {{-- <button class="topbar-toggler more"><i class="las la-search"></i></button> --}}
        
    </div>
    <nav class="navbar navbar-header navbar-expand-lg">
        <div class="container-fluid">
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                    <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                        aria-expanded="false">
                        <img src="{{ Auth::user()->avatar_path ? asset('storage/' . Auth::user()->avatar_path) : asset('assets/img/profile.jpg') }}" alt="user-img" width="36" class="img-circle">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <div class="dropdown-item user-box">
                                <div class="u-img"><img src="{{ Auth::user()->avatar_path ? asset('storage/' . Auth::user()->avatar_path) : asset('assets/img/profile.jpg') }}" alt="user"></div>
                                <div class="u-text">
                                    <h4>{{ Auth::user()->name }}</h4>
                                    <p class="text-muted">{{ Auth::user()->email }}</p>
                                    <a href="{{ route('profile.edit')}}" class="btn btn-rounded btn-danger btn-sm">View Profile</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="la la-power-off"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggleSidebar = document.getElementById("toggleSidebar");
    const body = document.body;

    toggleSidebar.addEventListener("click", function () {
        body.classList.toggle("nav_open"); 
    });
});

</script>