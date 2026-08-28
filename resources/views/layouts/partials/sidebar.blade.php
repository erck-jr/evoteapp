<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="index.html">
            <span class="align-middle">Dashboard Admin</span>
        </a>
        <ul class="sidebar-nav">
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-home"></i> <span class="align-middle">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item">
                <span class="sidebar-link text-uppercase text-white">Master Data</span>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/kelas') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
                    <i class="fa-solid fa-building-columns"></i> <span class="align-middle">Kelas</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/siswa') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
                    <i class="fa-solid fa-people-group"></i> <span class="align-middle">Siswa</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/periods') ? 'active' : '' }}" href="{{ route('admin.periods.index') }}">
                    <i class="fa-solid fa-calendar-check"></i> <span class="align-middle">Periode Pemilihan</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/paslon*') ? 'active' : '' }}" href="{{ route('admin.paslon.index') }}">
                    <i class="fa-solid fa-people-arrows"></i> <span class="align-middle">Data Paslon</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/votes') ? 'active' : '' }}" href="{{ route('admin.vote.index') }}">
                    <i class="fa-solid fa-square-poll-vertical"></i> <span class="align-middle">Data Hasil</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/otp-management*') ? 'active' : '' }}" href="{{ route('admin.otp.index') }}">
                    <i class="fa-solid fa-key"></i> <span class="align-middle">Manajemen OTP Siswa</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/ba*') ? 'active' : '' }}" href="{{ route('admin.ba.index') }}">
                    <i class="fa-solid fa-file-word"></i> <span class="align-middle">Berita Acara</span>
                </a>
            </li>
            <li class="sidebar-item">
                <span class="sidebar-link text-uppercase text-white">Pengaturan</span>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/pengaturan') ? 'active' : '' }}" href="{{ route('admin.setting') }}">
                    <i class="fa-solid fa-gears"></i> <span class="align-middle">Data Sekolah</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link {{ Request::is('admin/user') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">
                    <i class="fa-solid fa-user"></i> <span class="align-middle">Pengaturan Admin</span>
                </a>
            </li>
            <li class="sidebar-item mt-4">
                <a href="#" class="sidebar-link bg-warning text-center text-dark rounded" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-right-from-bracket text-dark me-2"></i>Log out
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</nav>
