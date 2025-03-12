@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Presensi Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Kalender Presensi</li>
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
                                <h3 class="card-title">Kalender Presensi</h3>
                            </div>
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @elseif(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif

                                <!-- ✅ AdminLTE Calendar -->
                                <div id="attendanceCalendar"></div>

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script src="{{ asset('plugins/fullcalendar/main.min.css') }}"></script>

        <script src="{{ asset('plugins/fullcalendar/main.min.js') }}"></script>
        <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>

        {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.11.3/main.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.11.3/main.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script> --}}

        <script>
            // ✅ Prevent closing the tab with unsaved changes
            document.addEventListener("DOMContentLoaded", function() {
                var calendarEl = document.getElementById("attendanceCalendar");

                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: "dayGridMonth",
                    selectable: true,
                    editable: false,
                    events: "{{ route('attendance.events') }}",
                    eventClick: function(info) {
                        alert("Attendance Status: " + info.event.title);
                    },
                    dateClick: function(info) {
                        let selectedDate = info.dateStr;
                        let today = moment().format('YYYY-MM-DD');

                        // ✅ Prevent selecting future dates
                        if (moment(selectedDate).isAfter(today, 'day')) {
                            alert("Anda tidak dapat memilih tanggal di masa depan!");
                            return;
                        }

                        // ✅ Redirect to attendance list for selected date
                        window.location.href = "{{ route('attendance.list-calendar') }}?date=" + selectedDate;
                    },
                    eventDidMount: function(info) {
                        // ✅ Add tooltip for event details
                        $(info.el).tooltip({
                            title: info.event.title,
                            placement: "top",
                            trigger: "hover"
                        });
                    }
                });

                calendar.render();
            });
        </script>
    @endpush
@endsection
