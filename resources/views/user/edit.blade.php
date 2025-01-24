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
                                <!-- form start -->
                                <form id="create_user_form" method="POST">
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
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="file" name="user_photo_url"
                                                                class="custom-file-input" id="exampleInputFile">
                                                            <label class="custom-file-label" for="exampleInputFile">Pilih
                                                                file...</label>
                                                        </div>
                                                    </div>
                                                </div>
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
                                        <button type="submit" class="btn btn-primary">Submit</button>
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
            var today = new Date();
            var formattedToday = today.getFullYear() + '-' + (today.getMonth() + 1).toString().padStart(2, '0') +
                '-' + today.getDate().toString().padStart(2, '0');

            // TempusDominus date picker configuration
            $('#user_work_period').datetimepicker({
                format: 'MM/DD/YYYY',
                maxDate: formattedToday // Disable the current day and all future dates
            });
        });

        $(document).ready(function() {
            const token = sessionStorage.getItem('auth_token');

            const jobTitleSelect = $('#user_job_title');
            const workUnitSelect = $('#user_work_unit');

            // Disable Job Title select initially
            jobTitleSelect.prop('disabled', true);

            // Handle Work Unit select change event
            workUnitSelect.on('change', async function() {
                const workUnitId = $(this).val();

                if (!workUnitId) {
                    // If no work unit is selected, reset and disable job title
                    jobTitleSelect.html('<option value="">Select Job Title</option>').prop('disabled',
                        true);
                    return;
                }

                try {
                    // Fetch job titles based on selected work unit
                    // const response = await axios.get(`/api/get-job-titles/${workUnitId}`);

                    // Dynamically construct the URL with the workUnitId
                    const response = await axios.get(
                        `{{ url('/api/get-job-titles') }}/${workUnitId}`, {
                            headers: {
                                Authorization: 'Bearer ' + token
                            }
                        });

                    // Populate Job Title dropdown
                    jobTitleSelect.html('<option value="">Select Job Title</option>'); // Reset options
                    response.data.data.forEach(jobTitle => {
                        jobTitleSelect.append(
                            `<option value="${jobTitle.job_title_id}">${jobTitle.job_title_name}</option>`
                        );
                    });

                    // Enable Job Title select
                    jobTitleSelect.prop('disabled', false);
                } catch (error) {
                    // SweetAlert error handling
                    const errorMessage = error.response?.data?.message ||
                        'An unexpected error occurred.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonText: 'OK',
                    });

                    // Reset and disable Job Title dropdown
                    jobTitleSelect.html('<option value="">Select Job Title</option>').prop('disabled',
                        true);
                }
            });

            document.getElementById('create_user_form').addEventListener('submit', async (e) => {
                e.preventDefault(); // Prevent the default form submission behavior.

                const token = sessionStorage.getItem('auth_token');
                const formData = new FormData(e.target);

                // Retrieve the user_id from the form input
                const userId = formData.get('user_id'); // Assumes an input with name="user_id"

                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }

                // Replace :userId in the URL with the actual user ID
                const updateUserBaseUrl = "{{ route('api.update.user', ['userId' => ':userId']) }}";
                const updateUserUrl = updateUserBaseUrl.replace(':userId', userId);

                try {
                    // Send the PUT request to the updated URL
                    const response = await axios.post(updateUserUrl, formData, {
                        headers: {
                            Authorization: 'Bearer ' + token,
                        },
                    });

                    Swal.fire({
                        title: 'Success!',
                        text: response.data.message,
                        icon: 'success',
                        confirmButtonText: 'Go to Dashboard',
                    }).then(() => {
                        window.location.href = "/employee/list";
                    });

                } catch (error) {
                    console.log('error', error);

                    // Extract error messages
                    const errorMessages = error.response?.data?.errors?.map(err => err.message).join(
                        '\n') || 'An error occurred!';

                    // Show errors using SweetAlert
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessages, // Display error messages
                        icon: 'error',
                        confirmButtonText: 'Try Again',
                    });
                }


            });


        });
    </script>
@endpush
