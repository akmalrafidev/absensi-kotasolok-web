@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Detail Data Cuti Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Detail Data Cuti Pegawai</li>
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
                                <h3 class="card-title">
                                    Data Cuti Detail dari <span style="font-weight: bold">
                                        {{ $leaveData->user->user_first_name }} {{ $leaveData->user->user_last_name }}
                                    </span>
                                </h3>


                            </div>
                            <div class="card-body">
                                <div class="col-sm-12">
                                    {{-- error or success section  --}}
                                </div>
                                <div class="col-sm-12">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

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
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <tbody>
                                            <tr>
                                                <th><i class="fas fa-id-badge"></i> Nomor Identitas Pegawai</th>
                                                <td>{{ $leaveData->user->user_nip }}</td>

                                                <th><i class="fas fa-user"></i> Nama Lengkap</th>
                                                <td>{{ $leaveData->user->user_first_name }}
                                                    {{ $leaveData->user->user_last_name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt"></i> Tanggal Mulai</th>
                                                <td>{{ $leaveData->leave_history_from }}</td>

                                                <th><i class="fas fa-calendar-check"></i> Tanggal Akhir</th>
                                                <td>{{ $leaveData->leave_history_to }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-list"></i> Jenis Cuti</th>
                                                <td>Cuti {{ $leaveData->getTranslatedLeaveTypeAttribute() }}</td>

                                                <th><i class="fas fa-map-marker-alt"></i> Alamat selama Cuti</th>
                                                <td>{{ $leaveData->leave_history_address }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-file-alt"></i> Deskripsi Pengajuan Cuti</th>
                                                <td colspan="3">{{ $leaveData->leave_history_description }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone"></i> Nomor yang Bisa Dihubungi</th>
                                                <td>{{ $leaveData->leave_history_phone }}</td>

                                                <th><i class="fas fa-user-check"></i> Cuti Diproses oleh</th>
                                                <td>
                                                    {{ $leaveData->approvedBy ? $leaveData->approvedBy->user_first_name . ' ' . $leaveData->approvedBy->user_last_name : 'Tidak ada data' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-info-circle"></i> Status Pengajuan Cuti</th>
                                                <td>
                                                    <span
                                                        class="badge
                                                        @if ($leaveData->leave_history_status === 'In Review') badge-info
                                                        @elseif($leaveData->leave_history_status === 'Approved') badge-success
                                                        @elseif($leaveData->leave_history_status === 'Rejected') badge-danger
                                                        @else badge-secondary @endif">
                                                        {{ $leaveData->getTranslatedLeaveStatusAttribute() }}
                                                    </span>
                                                </td>

                                                <th><i class="fas fa-comment"></i> Alasan Penerimaan/Penolakan</th>
                                                <td>{{ $leaveData->leave_history_approval_reason ?? 'Belum ada data' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-tie"></i> Status dari Kepala Dinas</th>
                                                <td>
                                                    <span
                                                        class="badge
                                                        @if ($leaveData->leave_history_head_of_department_approval === 'In Review') badge-info
                                                        @elseif($leaveData->leave_history_head_of_department_approval === 'Approved') badge-success
                                                        @elseif($leaveData->leave_history_head_of_department_approval === 'Rejected') badge-danger
                                                        @else badge-secondary @endif">
                                                        {{ $leaveData->getTranslatedLeaveHeadOfDepartmentStatusAttribute() }}
                                                    </span>
                                                </td>

                                                <th><i class="fas fa-comment-dots"></i> Alasan Kepala Dinas</th>
                                                <td>{{ $leaveData->leave_history_head_of_department_approval_reason ?? 'Belum ada data' }}
                                                </td>
                                            </tr>
                                            @if (
                                                $leaveData->leave_history_status == 'Approved' &&
                                                    $leaveData->leave_history_head_of_department_approval == 'Approved' &&
                                                    Auth::user()->user_id == $leaveData->user_id)
                                                <tr>
                                                    <th><i class="fas fa-print"></i> Form Persetujuan Cuti</th>
                                                    <td colspan="3">
                                                        <a href="{{ route('leave.show-form', ['leaveId' => $leaveData->leave_history_id]) }}"
                                                            target="_blank" class="btn btn-outline-primary">
                                                            <i class="fa fa-book"></i> Cetak Form
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-print"></i> Upload Persetujuan Cuti yang
                                                        Ditandatangani
                                                        Kepala Dinas (pdf, jpeg)</th>
                                                    <td colspan="3">
                                                        <form action="{{ route('leave.upload-approval') }}" method="POST"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="leave_history_id"
                                                                value="{{ $leaveData->leave_history_id }}">
                                                            <input type="file" name="leave_history_approval_file"
                                                                accept=".pdf,.png,.jpeg,.jpg" required>
                                                            <button type="submit" class="btn btn-outline-primary mt-2">
                                                                <i class="fa fa-upload"></i> Upload
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endif


                                            <tr>
                                                <th><i class="fas fa-file"></i> File Persetujuan Cuti yang Ditandatangani
                                                    Kepala
                                                    Dinas</th>
                                                <td colspan="3">
                                                    @if ($leaveData->leave_history_approval_file)
                                                        <a href="{{ asset('storage/' . $leaveData->leave_history_approval_file) }}"
                                                            target="_blank" class="btn btn-outline-success">
                                                            <i class="fa fa-file"></i> Lihat File
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Belum ada file diunggah</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Separate Form Section -->
                        @if (
                            $leaveData->leave_history_status == 'In Review' &&
                                Auth::user()->user_id != $leaveData->user_id &&
                                Auth::user()->jobTitle->job_title_role != 'Head of Department' &&
                                Auth::user()->jobTitle->job_title_role != 'Admin')
                            <hr>

                            <div class="card mt-4">
                                <div class="card-body">
                                    <form method="POST"
                                        action="{{ route('leave.approval', ['leaveId' => $leaveData->leave_history_id]) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="kedinasan">Pilih Keputusan untuk Pengajuan Cuti</label>
                                                <select class="custom-select rounded-0" name="leave_history_status"
                                                    id="leave_history_status">
                                                    <option selected disabled>-- Pilih Keputusan --</option>
                                                    <option value="Rejected"
                                                        {{ $leaveData->leave_history_id === 'Rejected' ? 'selected' : '' }}>
                                                        Tolak Pengajuan</option>
                                                    <option value="Approved"
                                                        {{ $leaveData->leave_history_id === 'Approved' ? 'selected' : '' }}>
                                                        Terima Pengajuan</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Alasan Penerimaan/Penolakan Cuti</label>
                                                <input type="text" class="form-control"
                                                    name="leave_history_approval_reason" placeholder="Isi alasan">
                                            </div>
                                        </div>

                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif

                        @if (Auth::user()->jobTitle->job_title_role == 'Head of Department' &&
                                $leaveData->leave_history_status == 'Approved' &&
                                $leaveData->leave_history_head_of_department_approval == 'In Review')
                            <hr>
                            <div class="card mt-4">
                                <div class="card-body">
                                    <form method="POST"
                                        action="{{ route('leave.approval', ['leaveId' => $leaveData->leave_history_id]) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Pilih Keputusan untuk Pengajuan Cuti</label>
                                                <select class="custom-select rounded-0" name="leave_history_status"
                                                    id="leave_history_status">
                                                    <option selected disabled>-- Pilih Keputusan --</option>
                                                    <option value="Rejected"
                                                        {{ $leaveData->leave_history_id === 'Rejected' ? 'selected' : '' }}>
                                                        Tolak Pengajuan</option>
                                                    <option value="Approved"
                                                        {{ $leaveData->leave_history_id === 'Approved' ? 'selected' : '' }}>
                                                        Terima Pengajuan</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Alasan Penerimaan/Penolakan Cuti</label>
                                                <input type="text" class="form-control"
                                                    name="leave_history_approval_reason" placeholder="Isi alasan">
                                            </div>
                                        </div>

                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </section>

    </div>
@endsection

{{-- @push('scripts')
    <script>
        document.getElementById('leave_acceptance_form').addEventListener('submit', async (e) => {
            e.preventDefault(); // Prevent the default form submission behavior.

            const token = sessionStorage.getItem('auth_token');
            const formData = new FormData(e.target);

            // Retrieve the user_id from the form input
            const leaveId = formData.get('leave_history_id'); // Assumes an input with name="user_id"

            // Replace :leaveId in the URL with the actual user ID
            const updateUserLeaveBaseUrl =
                "{{ route('api.leave-history.acceptance', ['leaveId' => ':leaveId']) }}";
            const updateUserLeaveUrl = updateUserLeaveBaseUrl.replace(':leaveId', leaveId);

            try {
                // Send the PUT request to the updated URL
                const response = await axios.post(updateUserLeaveUrl, formData, {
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
                    window.location.href = "/leave/list";
                });

            } catch (error) {
                console.log('error', error);

                // Extract and format the error messages
                // const errorMessages = error.response?.data?.errors?.map(err => err.message).join(
                //     '\n') || 'An error occurred.';
                const errorMessages = error.response?.data?.error || 'An error occurred.';

                // Show the errors using SweetAlert
                Swal.fire({
                    title: 'Error!',
                    text: errorMessages, // Display the concatenated error messages
                    icon: 'error',
                    confirmButtonText: 'Try Again',
                });
            }

        });
    </script>
@endpush --}}
