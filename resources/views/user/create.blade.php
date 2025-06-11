@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Tambah Data Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Tambah Data Pegawai</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <section class="col-lg-12 connectedSortable">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Tambah Data Pegawai</h3>
                                <br>
                                <p>Masukkan data pegawai baru</p>
                            </div>
                            <div class="card-body">
                                <!-- form start -->
                                <form method="POST" action="{{ route('employee.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="col-sm-12">
                                            @if ($errors->any())
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    @foreach ($errors->all() as $error)
                                                        <p>{{ $error }}</p>
                                                    @endforeach
                                                    <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="kedinasan">Pilih Kedinasan</label>
                                                    <select class="custom-select rounded-0" name="office_id" id="kedinasan">
                                                        @foreach ($offices as $office)
                                                            <option value="{{ $office->office_id }}">
                                                                {{ $office->office_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nomor Identitas Pegawai</label>
                                                    <input type="text" class="form-control" name="user_nip"
                                                        value="{{ old('user_nip') }}" id="nip"
                                                        placeholder="Masukkan NIP Pegawai">
                                                </div>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nama Depan Pegawai</label>
                                                    <input type="text" class="form-control" name="user_first_name"
                                                        value="{{ old('user_first_name') }}"
                                                        placeholder="Nama Depan Pegawai">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nama Tengah dan Terakhir Pegawai</label>
                                                    <input type="text" class="form-control" name="user_last_name"
                                                        value="{{ old('user_last_name') }}"
                                                        placeholder="Nama Tengah dan Terakhir Pegawai">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Email Pegawai</label>
                                                    <input type="email" name="user_email" value="{{ old('user_email') }}"
                                                        class="form-control" autocomplete="off" id="user_email"
                                                        placeholder="emailpegawai@gmail.com ...">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="password">Password</label>
                                                    <input type="password" name="user_password"
                                                        value="{{ old('user_password') }}" class="form-control"
                                                        autocomplete="off" id="user_password" placeholder=".......">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">

                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nomor Handphone (08xxxxxxx)</label>
                                                    <input type="text" class="form-control" name="user_phone_number"
                                                        value="{{ old('user_phone_number') }}" id="user_phone_number"
                                                        placeholder="08xxxxxx">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">Foto Pegawai (.jpg, .png)</label>
                                                    {{-- <div class="input-group">
                                                            <input type="file" name="user_photo_url" value="{{ old('user_photo_url') }}"/>
                                                            <label class="custom-file-label" for="exampleInputFile">Pilih
                                                                file...</label>
                                                    </div> --}}
                                                    <input type="file" name="user_photo_url"
                                                        value="{{ old('user_photo_url') }}" id="">
                                                </div>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="kedinasan">Unit Kerja</label>
                                                    <select id="kedinasan" name="org_unit_id"
                                                        class="form-control select2" style="width: 100%;" required>
                                                        <option value="" disabled selected>Pilih Unit Kerja</option>
                                                        @foreach ($org_units as $orgUnit)
                                                            <option value="{{ $orgUnit->org_unit_id }}"
                                                                {{ in_array($orgUnit->org_unit_id, $headRoleUnits) ? 'disabled' : '' }}>
                                                                {{ $orgUnit->org_unit_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="user_work_period" class="form-label">Masa Aktif
                                                        Kerja:</label>
                                                    <div class="input-group date" id="user_work_period_datepicker"
                                                        data-target-input="nearest">
                                                        <input type="date" id="user_work_period"
                                                            name="user_work_period"
                                                            value="{{ old('user_work_period') }}"
                                                            max="{{ Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                                        {{-- Added required for consistency --}}
                                                        {{-- <div class="input-group-append"
                                                            data-target="#user_work_period_datepicker"
                                                            data-toggle="datetimepicker">
                                                            <div class="input-group-text"><i class="fa fa-calendar"></i>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary" id="submit-button">Submit Data
                                            Pegawai</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- InputMask -->
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for the dropdown
            $('#kedinasan').select2({
                placeholder: 'Pilih Unit Kerja',
                allowClear: true,
                width: '100%' // Adjust the width as needed
            });
        });

        $(function() {
            $('#user_work_period_datepicker').datetimepicker({
                format: 'DD/MM/YYYY', // Specify the format to match your model and seeder
                // Add other options as needed, e.g., to disable future dates:
                maxDate: moment() // Requires moment.js, typically comes with Tempus Dominus
            });
        });
        // $(function() {
        //     // Get today's date in the required format
        //     const today = new Date();
        //     const formattedToday =
        //         today.getFullYear() +
        //         '-' +
        //         (today.getMonth() + 1).toString().padStart(2, '0') +
        //         '-' +
        //         today.getDate().toString().padStart(2, '0');

        //     // TempusDominus date picker configuration
        //     $('#user_work_period').datetimepicker({
        //         format: 'MM/DD/YYYY',
        //         maxDate: formattedToday, // Disable future dates
        //         icons: {
        //             time: 'far fa-clock',
        //             date: 'far fa-calendar',
        //             up: 'fas fa-chevron-up',
        //             down: 'fas fa-chevron-down',
        //             previous: 'fas fa-chevron-left',
        //             next: 'fas fa-chevron-right',
        //             today: 'far fa-calendar-check',
        //             clear: 'fas fa-trash-alt',
        //             close: 'fas fa-times',
        //         },
        //     });

        //     // Handle date selection and update input value
        //     $('#user_work_period').on('dp.change', function(e) {
        //         const selectedDate = e.date ? e.date.format('MM/DD/YYYY') : '';
        //         $(this).find('input').val(selectedDate);
        //     });
        // });

        document.addEventListener("DOMContentLoaded", function() {
            function enforceNumericInput(input) {
                input.addEventListener("input", function() {
                    this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
                });

                input.addEventListener("keydown", function(event) {
                    // Allow: backspace, delete, tab, and arrow keys
                    if ([8, 9, 37, 39, 46].includes(event.keyCode)) {
                        return;
                    }

                    // Prevent negative numbers (block "-")
                    if (event.key === "-") {
                        event.preventDefault();
                    }

                    // Prevent entering non-numeric values
                    if (event.key < "0" || event.key > "9") {
                        event.preventDefault();
                    }
                });
            }

            // Apply to both NIP and Phone Number fields
            enforceNumericInput(document.getElementById("nip"));
            enforceNumericInput(document.getElementById("user_phone_number"));
        });
    </script>
@endpush
