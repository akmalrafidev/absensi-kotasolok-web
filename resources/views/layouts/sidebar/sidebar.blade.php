<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="{{ asset('dist/img/logo-eattend-web.png') }}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">E-Attend</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-self-center">
            <div class="image">
                <img src="{{ Auth::user()->user_photo_url ? asset('storage/' . Auth::user()->user_photo_url) : asset('dist/img/no-image.png') }}"
                    class="img-circle elevation-2" alt="User Image">

            </div>
            <div class="info">
                <a class="d-block">{{ Auth::user()->user_first_name }} {{ Auth::user()->user_last_name }}</a>
                <a class="d-block">{{ optional(Auth::user()->orgUnit)->org_unit_name }}</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ $title == 'Dashboard' ? 'active' : '' }}">
                        <i class="nav-icon ion ion-cube mr-2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Pegawai Menu -->
                <li
                    class="nav-item has-treeview {{ in_array($title, ['List Pegawai', 'Pegawai Non-aktif', 'Hak Akses']) ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ in_array($title, ['List Pegawai', 'Pegawai Non-aktif', 'Hak Akses']) ? 'active' : '' }}">
                        <i class="nav-icon ion ion-person-stalker mr-2"></i>
                        <p>Pegawai <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('employee.list') }}"
                                class="nav-link {{ $title == 'List Pegawai' ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <p>Daftar Pegawai</p>
                            </a>
                        </li>
                        @if (in_array(optional(Auth::user()->orgUnit)->org_unit_name, ['Admin', 'Sekretaris', 'Kepala Dinas']))
                            <li class="nav-item">
                                <a href="{{ route('employee.non_active') }}"
                                    class="nav-link {{ $title == 'Pegawai Non-aktif' ? 'active' : '' }}">
                                    <i class="fas fa-user-slash nav-icon"></i>
                                    <p>Pegawai Non-aktif</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('employee.access_control') }}"
                                    class="nav-link {{ $title == 'Hak Akses' ? 'active' : '' }}">
                                    <i class="fas fa-user-cog nav-icon"></i>
                                    <p>Hak Akses</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

                <!-- Presensi Menu -->
                <li
                    class="nav-item has-treeview {{ in_array($title, ['List Presensi Pegawai', 'Kalender Presensi']) ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ in_array($title, ['List Presensi Pegawai', 'Kalender Presensi']) ? 'active' : '' }}">
                        <i class="nav-icon ion ion-folder mr-2"></i>
                        <p>Presensi <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('attendance.list') }}"
                                class="nav-link {{ $title == 'List Presensi Pegawai' ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Presensi</p>
                            </a>
                        </li>
                        @if (optional(Auth::user()->orgUnit)->org_unit_name === 'Admin')
                            <li class="nav-item">
                                <a href="{{ route('qr-code.generator') }}" class="nav-link" target="_blank">
                                    <i class="fas fa-qrcode nav-icon"></i>
                                    <p>QR Code Presensi</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('office.index') }}"
                                    class="nav-link {{ $title == 'Kantor' ? 'active' : '' }}">
                                    <i class="fas fa-user-cog nav-icon"></i>
                                    <p>Kantor</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

                <!-- Cuti Menu -->
                <li
                    class="nav-item has-treeview {{ in_array($title, ['Daftar Cuti', 'Atur Kuota Cuti']) ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ in_array($title, ['Daftar Cuti', 'Atur Kuota Cuti']) ? 'active' : '' }}">
                        <i class="nav-icon ion ion-coffee mr-2"></i>
                        <p>Cuti <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('leave.list') }}"
                                class="nav-link {{ $title === 'Daftar Cuti' ? 'active' : '' }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>Daftar Cuti</p>
                            </a>
                        </li>
                        @if (in_array(optional(Auth::user()->orgUnit)->org_unit_name, ['Admin', 'Kepala Dinas', 'Sekretaris']))
                            <li class="nav-item">
                                <a href="{{ route('leave.quota.settings') }}"
                                    class="nav-link {{ $title === 'Atur Kuota Cuti' ? 'active' : '' }}">
                                    <i class="fas fa-cogs nav-icon"></i>
                                    <p>Atur Kuota Cuti</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

                <!-- Jabatan Menu -->

                @if (optional(Auth::user()->orgUnit)->org_unit_name === 'Admin')
                    <li class="nav-item has-treeview {{ in_array($title, ['Menu Jabatan']) ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ in_array($title, ['Menu Jabatan']) ? 'active' : '' }}">
                            <i class="nav-icon ion ion-folder mr-2"></i>
                            <p>Menu Jabatan <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('office.index') }}"
                                    class="nav-link {{ $title == 'Kantor' ? 'active' : '' }}">
                                    <i class="fas fa-user-cog nav-icon"></i>
                                    <p>Kantor</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('orgUnit.index') }}"
                                    class="nav-link {{ $title == 'Jabatan' ? 'active' : '' }}">
                                    <i class="fas fa-user-cog nav-icon"></i>
                                    <p>Jabatan</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Logout -->
                <li class="nav-item mt-3">
                    <button type="button" class="btn btn-block bg-gradient-danger"
                        onclick="confirmLogout()">Logout</button>
                    <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
                        @csrf</form>
                </li>
            </ul>
        </nav>
    </div>

    @push('scripts')
        <script>
            function confirmLogout() {
                Swal.fire({
                    title: 'Logout?',
                    text: "Apakah Anda yakin ingin logout dari sistem?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Logout',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logoutForm').submit();
                    }
                });
            }
        </script>
    @endpush
</aside>
