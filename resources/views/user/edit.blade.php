@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Data Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Edit Data Pegawai</li>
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
                                <h3 class="card-title">Silahkan isi form untuk mengubah data pegawai.</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-12">
                                    <div id="error-messages"></div> <!-- This will display errors -->
                                </div>
                                <!-- form start -->
                                <form id="update_user_form" method="POST">
                                    @csrf

                                    <input required type="text" name="user_id" id="user_id" hidden
                                        value="{{ $user->user_id }}">
                                    <div class="card-body">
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
                                                    <input required type="text" class="form-control" name="user_nip"
                                                        id="nip" placeholder="Masukkan NIP Pegawai"
                                                        value="{{ $user->user_nip }}">
                                                </div>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nama Depan Pegawai</label>
                                                    <input required type="text" class="form-control"
                                                        name="user_first_name" placeholder="Nama Depan Pegawai"
                                                        value="{{ $user->user_first_name }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nama Tengah dan Terakhir Pegawai</label>
                                                    <input required type="text" class="form-control"
                                                        name="user_last_name" placeholder="Nama Tengah dan Terakhir Pegawai"
                                                        value="{{ $user->user_last_name }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Email Pegawai</label>
                                                    <input required type="email" name="user_email" class="form-control"
                                                        autocomplete="off" id="user_email"
                                                        placeholder="emailpegawai@gmail.com ..."
                                                        value="{{ $user->email }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="password">Password</label>
                                                    <input type="password" name="user_password" class="form-control"
                                                        autocomplete="off" id="user_password" placeholder=".......">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">

                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Nomor Handphone (08xxxxxxx)</label>
                                                    <input required type="number" class="form-control"
                                                        name="user_phone_number" id="user_phone_number"
                                                        placeholder="08xxxxxx" value="{{ $user->user_phone_number }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">Foto Pegawai (.jpg, .png)</label>
                                                    {{-- <div class="input-group">
                                                            <input type="file" name="user_photo_url"/>
                                                            <label class="custom-file-label" for="exampleInputFile">Pilih
                                                                file...</label>
                                                    </div> --}}
                                                    <input type="file" name="user_photo_url" id="">
                                                </div>

                                                <p>Foto saat ini:</p>
                                                <img class="img-fluid" src="{{ asset('storage/' . $user->user_photo_url) }}"
                                                    alt="Foto pegawai..." style="max-height: 120px; object-fit: contain;">
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="row">
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label for="kedinasan">Unit Kerja</label>
                                                    <select class="custom-select rounded-0" name="user_work_unit"
                                                        id="user_work_unit" id="kedinasan">
                                                        <option disabled selected>Pilih Unit Kerja</option>
                                                        @foreach ($work_units as $work_unit)
                                                            <option value="{{ $work_unit->work_unit_id }}"
                                                                {{ $work_unit->work_unit_id == $user->user_work_unit ? 'selected' : '' }}>
                                                                {{ $work_unit->work_unit_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">


                                                <div class="form-group">
                                                    <label>Bagian Pekerjaan</label>
                                                    <select class="custom-select rounded-0" name="user_job_title"
                                                        id="user_job_title" required>
                                                        <option disabled>Select a Job Title</option>
                                                        @foreach ($job_titles as $job_title)
                                                            <option value="{{ $job_title->job_title_id }}"
                                                                {{ $job_title->job_title_id == $user->user_job_title ? 'selected' : '' }}>
                                                                {{ $job_title->job_title_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">

                                                <div class="form-group">
                                                    <label>Masa Aktif Kerja</label>
                                                    <div class="input-group date" id="user_work_period"
                                                        data-target-input="nearest">
                                                        <input required type="text"
                                                            class="form-control datetimepicker-input"
                                                            name="user_work_period" data-target="#user_work_period"
                                                            value="{{ $user->user_work_period }}">
                                                        <div class="input-group-append" data-target="#user_work_period"
                                                            data-toggle="datetimepicker">
                                                            <div class="input-group-text"><i class="fa fa-calendar"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary" id="submit-button">Update Data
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
        $(function() {
            // Get today's date in the required format
            const today = new Date();
            const formattedToday =
                today.getFullYear() +
                '-' +
                (today.getMonth() + 1).toString().padStart(2, '0') +
                '-' +
                today.getDate().toString().padStart(2, '0');

            // TempusDominus date picker configuration
            $('#user_work_period').datetimepicker({
                format: 'MM/DD/YYYY',
                maxDate: formattedToday, // Disable future dates
                icons: {
                    time: 'far fa-clock',
                    date: 'far fa-calendar',
                    up: 'fas fa-chevron-up',
                    down: 'fas fa-chevron-down',
                    previous: 'fas fa-chevron-left',
                    next: 'fas fa-chevron-right',
                    today: 'far fa-calendar-check',
                    clear: 'fas fa-trash-alt',
                    close: 'fas fa-times',
                },
            });

            // Handle date selection and update input value
            $('#user_work_period').on('dp.change', function(e) {
                const selectedDate = e.date ? e.date.format('MM/DD/YYYY') : '';
                $(this).find('input').val(selectedDate);
            });
        });

        $(document).ready(function() {
            const token = sessionStorage.getItem('auth_token');

            const jobTitleSelect = $('#user_job_title');
            const workUnitSelect = $('#user_work_unit');

            // Fetch and populate Job Titles based on Work Unit
            async function fetchAndSetJobTitles(workUnitId, selectedJobTitleId = null) {
                if (!workUnitId) {
                    jobTitleSelect.html('<option value="">Select Job Title</option>').prop('disabled', true);
                    return;
                }

                try {
                    // Fetch job titles from the API
                    const response = await axios.get(`{{ url('/api/get-job-titles') }}/${workUnitId}`, {
                        headers: {
                            Authorization: 'Bearer ' + token,
                        },
                    });

                    // Populate the Job Title dropdown
                    jobTitleSelect.html('<option value="">Select Job Title</option>'); // Reset options
                    response.data.data.forEach((jobTitle) => {
                        jobTitleSelect.append(
                            `<option value="${jobTitle.job_title_id}" ${
                        jobTitle.job_title_id == selectedJobTitleId ? 'selected' : ''
                    }>${jobTitle.job_title_name}</option>`
                        );
                    });

                    // Enable the dropdown
                    jobTitleSelect.prop('disabled', false);
                } catch (error) {
                    // Show error message using SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to fetch job titles. Please try again.',
                        confirmButtonText: 'OK',
                    });

                    // Reset and disable the dropdown
                    jobTitleSelect.html('<option value="">Select Job Title</option>').prop('disabled', true);
                }
            }

            // Handle Work Unit change
            workUnitSelect.on('change', function() {
                const workUnitId = $(this).val();
                fetchAndSetJobTitles(workUnitId);
            });

            // Pre-fetch job titles for the user's current work unit
            const userWorkUnitId = workUnitSelect.val(); // Assume the work unit dropdown has a default value
            const selectedJobTitleId = jobTitleSelect.data(
                'selected-id'); // Pass the current job title ID as a data attribute
            fetchAndSetJobTitles(userWorkUnitId, selectedJobTitleId);

            // Handle form submission
            document.getElementById('update_user_form').addEventListener('submit', async (e) => {
                e.preventDefault();

                const form = e.target;
                const formData = new FormData(form);
                const errorContainer = document.getElementById('error-messages');
                const submitButton = document.getElementById('submit-button');

                // Get the user ID
                const userId = formData.get('user_id'); // Assumes an input with name="user_id"
                const updateUserBaseUrl = "{{ route('api.update.user', ['userId' => ':userId']) }}";
                const updateUserUrl = updateUserBaseUrl.replace(':userId', userId);

                // Clear previous error messages
                errorContainer.innerHTML = '';

                // Disable button & show loading state
                submitButton.disabled = true;
                submitButton.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Processing...`;

                try {
                    const response = await axios.post(updateUserUrl, formData);

                    Swal.fire({
                        title: 'Success!',
                        text: response.data.message,
                        icon: 'success',
                        confirmButtonText: 'Go to Dashboard',
                    }).then(() => {
                        window.location.href = "/employee/list";
                    });

                } catch (error) {
                    // Re-enable button
                    submitButton.disabled = false;
                    submitButton.innerHTML = "Submit";

                    $(document).ready(function() {
                        $(window).scrollTop(0);
                    });

                    if (error.response?.status === 422) {
                        let errors = error.response.data.errors;
                        let errorList = '';

                        Object.keys(errors).forEach((key) => {
                            errors[key].forEach((msg) => {
                                errorList += `<li>${msg}</li>`;
                            });
                        });

                        errorContainer.innerHTML = `
                <div class="alert alert-danger">
                    <strong>There were some issues with your input:</strong>
                    <ul>${errorList}</ul>
                </div>
            `;
                    } else {
                        errorContainer.innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error!</strong> ${error.response?.data?.errors?.message || 'An unexpected error occurred.'}
                </div>
            `;
                    }
                }
            });

        });
    </script>
@endpush
