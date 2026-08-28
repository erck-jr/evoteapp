@php
    $namaSiswa = session()->has('siswa_nisn') ? getSiswa(session('siswa_nisn'))->nama : '';
@endphp
<nav class="navbar navbar-expand navbar-light navbar-bg p-1">
    @auth
        <a class="sidebar-toggle js-sidebar-toggle">
            <i class="hamburger align-self-center"></i>
        </a>
    @endauth
    <img src="{{ asset('storage/images/logo/'. getDataSekolah('logo_sekolah')) }}" class="img-fluid me-2" width="50px">
    <span class="navbar-brand text-dark p-0">E-Vote App {{ getDataSekolah('nama_sekolah') }}</span>
    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            @if(session()->has('siswa_nisn') || Auth::check())
                <li class="nav-item">
                    <a class="nav-link d-inline-block" href="{{ url('/') }}">
                        <span class="text-dark"><i class="fa-solid fa-home me-2"></i>Beranda</span>
                    </a>
                </li>
                @if(session()->has('siswa_nisn'))
                    <li class="nav-item">
                        <a class="nav-link d-inline-block" href="{{ route('siswa.dashboard')}}">
                            <span class="text-dark"><i class="fa-solid fa-dashboard me-2"></i>Dashboard</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-inline-block" href="#" data-bs-toggle="dropdown">
                        <span class="text-dark"><i class="fa-solid fa-user me-2"></i>{{ session()->has('siswa_nisn') ? $namaSiswa : ucwords(Auth::user()->name) }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item" type="submit"><i class="fas fa-right-from-bracket me-2"></i>Log out</button>
                        </form>
                    </div>
                </li>
            @else
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-inline-block" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-dark">Login</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.login') }}">Login Admin</a></li>
                        <li><a class="dropdown-item" href="{{ route('siswa.login') }}">Login Siswa</a></li>
                    </ul>
                </li>
            @endif
        </ul>
    </div>
</nav>
