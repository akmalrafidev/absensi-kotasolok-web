@extends('layouts.main')

@section('container')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Pegawai</li>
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
                                <h3 class="card-title">Data Kantor</h3>
                            </div>
                            <div class="card-body">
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
                                <table id="officeTable" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Kantor</th>
                                            <th>Alamat</th>
                                            <th>Lokasi Pinpoint</th>
                                            <th>Radius Geolokasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- <pre>{{ json_encode($officeLocations, JSON_PRETTY_PRINT) }}</pre> --}}

                                        @foreach ($offices as $index => $office)
                                            <tr>
                                                <td>{{ $office->office_name }}</td>
                                                <td>{{ $office->office_address }}</td>
                                                <td>
                                                    <div id="officeLocation-{{ $office->office_id }}"
                                                        style="width: 400px; height:240px; border: 1px solid #ccc;"></div>

                                                </td>
                                                <td>{{ $office->office_geofence_radius }} meter</td>
                                                <td>
                                                    <a href="{{ route('office.edit', $office->office_id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-edit"></i> Ubah Data Kantor
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Kantor</th>
                                            <th>Alamat</th>
                                            <th>Lokasi Pinpoint</th>
                                            <th>Radius Geolokasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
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
        document.addEventListener("DOMContentLoaded", function() {
            $("#officeTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#officeTable_wrapper .col-md-6:eq(0)');

        })

        const officeLocations = @json($officeLocations)

        function initMap() {
            officeLocations.forEach(function(location) {
                const mapElement = document.getElementById(location.id);
                if (!mapElement) {
                    console.error(`Map container for ID ${location.id} not found`);
                    return;
                }

                const map = new google.maps.Map(mapElement, {
                    zoom: 15,
                    center: {
                        lat: parseFloat(location.lat),
                        lng: parseFloat(location.lng)
                    }
                });

                new google.maps.Marker({
                    position: {
                        lat: parseFloat(location.lat),
                        lng: parseFloat(location.lng)
                    },
                    map: map,
                    title: "Lokasi Kantor"
                });
            });
        }
    </script>
@endpush
