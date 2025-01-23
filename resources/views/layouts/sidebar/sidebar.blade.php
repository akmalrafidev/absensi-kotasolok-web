<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->user_first_name }} {{ Auth::user()->user_last_name }}</a>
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
                <!-- Add icons to the links using the .nav-icon class
       with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ $title == 'Dashboard' ? 'active' : '' }}">
                        <i class="nav-icon ion ion-cube mr-2"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <div id="" style="">
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}"
                            class="nav-link  {{ $title == 'List Pegawai' ? 'active' : '' }}">
                            <i class="nav-icon ion ion-person-stalker mr-2"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('attendance.list') }}"
                            class="nav-link  {{ $title == 'List Presensi Pegawai' ? 'active' : '' }}">
                            <i class="nav-icon ion ion-folder mr-2"></i>
                            <p>Presensi</p>
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Presensi Terkendala</p>
                                </a>
                            </li> --}}
                    </li>
                    {{-- <li class="nav-item">
                        <a href="{{ route('attendance.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Presensi
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a href="{{ route('leave.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Cuti
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
                </div>

                <div class="">
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-block bg-gradient-danger">Logout</button>

                        </form>
                        <a href="{{ route('logout') }}" class="nav-link" id="logout-link">

                        </a>
                    </li>
                </div>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>

</aside>
