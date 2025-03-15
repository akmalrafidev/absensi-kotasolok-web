@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Hak Akses Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('employee.access_control') }}">Hak Akses</a></li>
                            <li class="breadcrumb-item active">Edit Akses Pegawai</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <section class="col-lg-6 offset-lg-3">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Edit Hak Akses</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-12 mb-2">
                                    @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            @foreach ($errors->all() as $error)
                                                <p>{{ $error }}</p>
                                            @endforeach
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                <form action="{{ route('employee.update_access', $employee->user_id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="form-group">
                                        <label>Nama Pegawai</label>
                                        <input type="text" class="form-control"
                                            value="{{ $employee->user_first_name }} {{ $employee->user_last_name }}"
                                            disabled>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="work_unit_id">Unit Kerja</label>
                                                <select class="custom-select rounded-0" name="work_unit_id"
                                                    id="work_unit_id" required>
                                                    <option disabled selected>Pilih Unit Kerja</option>
                                                    @foreach ($workUnits as $workUnit)
                                                        <option value="{{ $workUnit->work_unit_id }}"
                                                            {{ $workUnit->work_unit_id == $employee->work_unit_id ? 'selected' : '' }}>
                                                            {{ $workUnit->work_unit_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="job_title_id">Bagian Pekerjaan</label>
                                                <select class="custom-select rounded-0" name="job_title_id"
                                                    id="job_title_id" required
                                                    data-selected-id="{{ $employee->job_title_id }}">
                                                    <option disabled>Select a Job Title</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('employee.access_control') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            const token = sessionStorage.getItem('auth_token');

            const jobTitleSelect = $('#job_title_id');
            const workUnitSelect = $('#work_unit_id');
            console.log('loading...')

            // Fetch and populate Job Titles based on Work Unit
            async function fetchAndSetJobTitles(workUnitId, selectedJobTitleId = null) {
                console.log('Work Unit Selected:', workUnitId); // Debugging Line
                console.log('Fetching Job Titles...'); // Debugging Line

                if (!workUnitId) {
                    jobTitleSelect.html('<option disabled>Select Job Title</option>').prop('disabled', true);
                    return;
                }

                try {
                    const response = await axios.get(`{{ url('/api/get-job-titles') }}/${workUnitId}`, {
                        headers: {
                            Authorization: 'Bearer ' + token
                        },
                    });

                    console.log('API Response:', response.data); // Debugging Line

                    jobTitleSelect.html('<option disabled>Select Job Title</option>'); // Reset options

                    response.data.data.forEach((jobTitle) => {
                        jobTitleSelect.append(
                            `<option value="${jobTitle.job_title_id}" ${
                    jobTitle.job_title_id == selectedJobTitleId ? 'selected' : ''
                }>${jobTitle.job_title_name}</option>`
                        );
                    });

                    jobTitleSelect.prop('disabled', false);
                } catch (error) {
                    console.error('Error fetching job titles:', error); // Debugging Line

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to fetch job titles. Please try again.',
                        confirmButtonText: 'OK',
                    });

                    jobTitleSelect.html('<option disabled>Select Job Title</option>').prop('disabled', true);
                }
            }


            // Handle Work Unit change
            workUnitSelect.on('change', function() {
                const workUnitId = $(this).val();
                fetchAndSetJobTitles(workUnitId);
            });

            // Pre-fetch job titles for the employee's current work unit
            const userWorkUnitId = workUnitSelect.val(); // Assume the work unit dropdown has a default value
            const selectedJobTitleId = jobTitleSelect.data('selected-id'); // Get selected job title ID
            fetchAndSetJobTitles(userWorkUnitId, selectedJobTitleId);
        });
    </script>
    @endpush
@endsection
