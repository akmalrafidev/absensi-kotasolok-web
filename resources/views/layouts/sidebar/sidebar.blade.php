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
                <a href="#" class="d-block">Alexander Pierce</a>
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
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link {{ $title == 'Dashboard' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                </li>

                {{-- ADMIN SECTION --}}

                <div id="admin-section" style="display: none">
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Presensi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Seluruh Presensi</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Presensi Terkendala</p>
                                </a>
                            </li> --}}
                        </ul>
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

                {{-- END OF ADMIN SECTION --}}


                {{-- HEAD OF DEPARTMENT SECTION --}}

                <div id="head-of-department-section" style="display: none">
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Presensi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Seluruh Presensi</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="../mailbox/compose.html" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Presensi Terkendala</p>
                                </a>
                            </li> --}}
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Presensi
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Cuti
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
                </div>

                {{-- END OF HEAD OF DEPARTMENT SECTION --}}


                {{-- SECRETARY SECTION --}}

                <div id="secretary-section" style="display: none">
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Presensi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Seluruh Presensi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../mailbox/compose.html" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Presensi Terkendala</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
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

                {{-- END OF SECRETARY SECTION --}}


                {{-- HEAD OF UNIT SECTION --}}

                <div id="head-of-unit-section" style="display: none">
                    <li class="nav-item">
                        <a href="{{ route('employee.list') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Pegawai
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Presensi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Seluruh Presensi</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="../mailbox/compose.html" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Presensi Terkendala</p>
                                </a>
                            </li> --}}
                        </ul>
                    </li>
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

                {{-- END OF HEAD OF UNIT SECTION --}}


                {{-- EMPLOYEE SECTION --}}

                <div id="employee-section" style="display: none">

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Presensi
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('attendance.list') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Seluruh Presensi</p>
                                </a>
                            </li>
                        </ul>
                    </li>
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

                {{-- END OF EMPLOYEE SECTION --}}

                <div class="">
                    <li class="nav-item">
                        <a href="{{ route('api.logout') }}" class="nav-link" id="logout-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Logout
                                <span class="badge badge-info right">2</span>
                            </p>
                        </a>
                    </li>
                </div>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            const token = sessionStorage.getItem('auth_token');

            if (!token) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            async function fetchUserRole() {
                try {
                    const response = await axios.get('{{ route('user.get-user-role') }}', {
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}`
                        }
                    });

                    const jobTitleRole = response.data.data
                        .job_title_role; // e.g., Admin, Head of Unit, etc.
                    console.log('User Role:', jobTitleRole);

                    // Map job titles to menu element IDs
                    const menuMapping = {
                        'Admin': 'admin-section',
                        'Head of Department': 'head-of-department-section',
                        'Secretary': 'secretary-section',
                        'Head of Unit': 'head-of-unit-section',
                        'Employee': 'employee-section'
                    };

                    // Show the corresponding menu block
                    const menuId = menuMapping[jobTitleRole];
                    if (menuId) {
                        document.getElementById(menuId).style.display = 'block';
                    }

                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Failed to fetch employee data!',
                    });

                    console.error('Failed to fetch user role:', error.response?.data?.message || error
                        .message);
                }
            }

            fetchUserRole();

            const logoutLink = document.getElementById("logout-link");

            logoutLink.addEventListener("click", function(e) {
                e.preventDefault(); // Prevent the default link behavior

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You will be logged out of your session.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, log me out!',
                    cancelButtonText: 'Cancel'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const token = sessionStorage.getItem(
                        'auth_token'); // Assuming you store the token here
                        if (!token) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'No active session found!',
                            });
                            return;
                        }

                        try {
                            const response = await axios.get('{{ route('api.logout') }}', {
                                headers: {
                                    'Authorization': `Bearer ${token}`
                                }
                            });

                            // Logout success
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.data
                                .message, // Logged out successfully
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                sessionStorage.removeItem(
                                'auth_token'); // Remove the token
                                window.location.href =
                                "{{ url('/') }}"; // Redirect to the default URL
                            });
                        } catch (error) {
                            // Handle error
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: error.response?.data?.message ||
                                    'Failed to logout. Please try again.',
                            });
                        }
                    }
                });
            });
        });
    </script>
</aside>
