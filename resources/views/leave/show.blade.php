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
                                <h3 class="card-title">Data Cuti Detail dari <span
                                        style="font-weight: bold">{{ $leaveData->user->user_first_name }}
                                        {{ $leaveData->user->user_last_name }}</span></h3>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-4">Nomor Identitas Pegawai</dt>
                                    <dd class="col-sm-8">{{ $leaveData->user->user_nip }}</dd>
                                    <dt class="col-sm-4">Nama Lengkap</dt>
                                    <dd class="col-sm-8">{{ $leaveData->user->user_first_name }}
                                        {{ $leaveData->user->user_last_name }}</dd>
                                    <dt class="col-sm-4">Tanggal Mulai</dt>
                                    <dd class="col-sm-8">{{ $leaveData->leave_history_from }}</dd>
                                    <dt class="col-sm-4">Tanggal Akhir</dt>
                                    <dd class="col-sm-8">{{ $leaveData->leave_history_to }}</dd>
                                    <dt class="col-sm-4">Jenis Cuti</dt>
                                    <dd class="col-sm-8">Cuti {{ $leaveData->getTranslatedLeaveTypeAttribute() }}</dd>
                                    <dt class="col-sm-4">Deskripsi Pengajuan Cuti</dt>
                                    <dd class="col-sm-8">{{ $leaveData->leave_history_description }}</dd>
                                    <dt class="col-sm-4">Alamat selama Cuti</dt>
                                    <dd class="col-sm-8">{{ $leaveData->leave_history_address }}</dd>
                                    <dt class="col-sm-4">Nomor yang Bisa Dihubungi selama Cuti</dt>
                                    <dd class="col-sm-8">{{ $leaveData->leave_history_phone }}</dd>


                                    <dt class="col-sm-4 mt-3"">Cuti Diproses oleh</dt>
                                    <dd class="col-sm-8 mt-3"">
                                        {{ $leaveData->approvedBy ? $leaveData->approvedBy->user_first_name . ' ' . $leaveData->approvedBy->user_last_name : 'Tidak ada data' }}

                                    </dd>
                                    <dt class="col-sm-4">Status Pengajuan Cuti</dt>
                                    <dd class="col-sm-8">
                                        <span
                                            class="badge
        @if ($leaveData->leave_history_status === 'In Review') badge-info
        @elseif($leaveData->leave_history_status === 'Approved') badge-success
        @elseif($leaveData->leave_history_status === 'Rejected') badge-danger
        @else badge-secondary @endif">
                                            {{ $leaveData->getTranslatedLeaveStatusAttribute() }}
                                        </span>
                                    </dd>

                                    <dt class="col-sm-4">Alasan Penerimaan/Penolakan Cuti oleh Verifikator</dt>
                                    <dd class="col-sm-8">
                                        {{ $leaveData->leave_history_approval_reason ?? "Belum ada data" }}
                                    </dd>

                                    <dt class="col-sm-4">Status Pengajuan dari Kepala Dinas</dt>
                                    <dd class="col-sm-8">
                                        <span
                                            class="badge
        @if ($leaveData->leave_history_head_of_department_approval === 'In Review') badge-info
        @elseif($leaveData->leave_history_head_of_department_approval === 'Approved') badge-success
        @elseif($leaveData->leave_history_head_of_department_approval === 'Rejected') badge-danger
        @else badge-secondary @endif">
                                            {{ $leaveData->getTranslatedLeaveHeadOfDepartmentStatusAttribute() }}
                                        </span>
                                    </dd>

                                    <dt class="col-sm-4">Alasan Penerimaan/Penolakan Cuti oleh Kepala Dinas</dt>
                                    <dd class="col-sm-8">
                                        {{ $leaveData->leave_history_head_of_department_approval_reason }}
                                    </dd>
                                </dl>
                                <section class="mt-5"></section>
                                @if ($leaveData->leave_history_status == 'In Review' && Auth::user()->user_id != $leaveData->user_id && Auth::user()->jobTitle->job_title_role != "Head of Department")

                                    <hr>
                                    <form method="POST" id="leave_acceptance_form">
                                        @csrf

                                        <input type="hidden" name="leave_history_id"
                                            value="{{ $leaveData->leave_history_id }}">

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
                                                <label for="exampleInputEmail1">Alasan Penerimaan/Penolakan Cuti</label>
                                                <input type="text" class="form-control"
                                                    name="leave_history_approval_reason" placeholder="Isi alasan">
                                            </div>
                                        </div>

                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                @endif

                                @if (
                                    Auth::user()->jobTitle->job_title_role == "Head of Department" &&
                                    $leaveData->leave_history_status == "Approved" &&
                                    $leaveData->leave_history_head_of_department_approval == "In Review"
                                )

                                    <hr>
                                    <form method="POST" id="leave_acceptance_form">
                                        @csrf

                                        <input type="hidden" name="leave_history_id"
                                            value="{{ $leaveData->leave_history_id }}">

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
                                                <label for="exampleInputEmail1">Alasan Penerimaan/Penolakan Cuti</label>
                                                <input type="text" class="form-control"
                                                    name="leave_history_approval_reason" placeholder="Isi alasan">
                                            </div>
                                        </div>

                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                @else
                                <span></span>
                                @endif

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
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
@endpush
