<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Permintaan dan Pemberian Cuti</title>

    {{-- AdminLTE & Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">

    <style>
        /* Ensure A4 size layout with small margins */
        @media print {
            body {
                width: 210mm;
                height: 297mm;
                margin: 5mm;
                /* Small margin */
                padding: 0;
                background: white;
                font-family: 'Times New Roman', Times, serif !important;
            }

            .print-container {
                width: 100%;
                height: auto;
                page-break-before: always;
                box-shadow: none !important;
                padding: 5mm;
            }

            .table {
                width: 100% !important;
                border-collapse: collapse;
                font-size: 12px;
                /* Slightly smaller for compact layout */
            }

            h3 {
                font-weight: bold;
                text-align: center;
                font-size: 14px;
            }
        }

        /* Full-width form without centering */
        .print-container {
            border: 1px solid #000;
            padding: 5mm;
            margin: 0;
            /* No centering, full A4 width */
            background: #fff;
            width: 100%;
            /* Full width */
            height: auto;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
            page-break-inside: avoid;
        }

        /* Table formatting */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            /* Smaller font to fit */
        }

        th,
        td {
            padding: 4px;
            /* Reduce padding to save space */
            border: 1px solid black;
        }

        /* Bold section headers */
        .section-header {
            font-weight: bold;
            background-color: #f2f2f2;
            text-align: left;
        }

        /* Fix printing border cutoff */
        @page {
            size: A4;
            margin: 5mm;
            /* Ensures content fits */
        }
    </style>


    <script>
        // Auto-print on load
        document.addEventListener("DOMContentLoaded", function() {
            window.print();
        });
    </script>
</head>

<body class="hold-transition">
    <div class="print-container">
        <h3>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h3>

        <table class="table table-bordered">
            <tr>
                <td colspan="4" class="section-header">I. Data Pegawai</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>{{ $formData->user->user_first_name }} {{ $formData->user->user_last_name }}</td>
                <td>NIP</td>
                <td>{{ $formData->user->user_nip }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>{{ $formData->user->jobTitle->job_title_name }}</td>
                <td>Masa Kerja</td>
                <td>{{ $formData->user->workPeriod() }}</td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td colspan="3">{{ $formData->user->workUnits->work_unit_name }}</td>
            </tr>
        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td colspan="4" class="section-header">II. JENIS CUTI YANG DIAMBIL</td>
            </tr>
            <tr>
                <td>1. Cuti Tahunan</td>
                <td>{{ $formData->getTranslatedLeaveTypeAttribute() == 'Tahunan' ? '✓' : '' }}</td>
                <td>2. Cuti Besar</td>
                <td></td>
            </tr>
            <tr>
                <td>3. Cuti Sakit</td>
                <td>{{ $formData->getTranslatedLeaveTypeAttribute() == 'Sakit' ? '✓' : '' }}</td>
                <td>4. Cuti Melahirkan</td>
                <td>{{ $formData->getTranslatedLeaveTypeAttribute() == 'Melahirkan' ? '✓' : '' }}</td>
            </tr>
            <tr>
                <td>5. Cuti karena Alasan Penting</td>
                <td></td>
                <td>4. Cuti di Luar Tanggungan Negara</td>
                <td></td>
            </tr>
        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td class="section-header">III. ALASAN CUTI</td>
            </tr>
            <tr>
                <td>{{ $formData->leave_history_description }}</td>
            </tr>
        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td colspan="6" class="section-header">IV. LAMANYA CUTI</td>
            </tr>
            <tr>
                <td>Selama</td>
                <td>
                    <span
                        style="text-decoration: {{ $formData->getLeaveDurationType() === 'day' ? 'none,' : 'line-through' }};">
                        (hari)
                    </span> /
                    <span
                        style="text-decoration: {{ $formData->getLeaveDurationType() === 'month' ? 'none,' : 'line-through' }};">
                        (bulan)
                    </span> /
                    <span
                        style="text-decoration: {{ $formData->getLeaveDurationType() === 'year' ? 'none,' : 'line-through' }};">
                        (tahun)
                    </span>
                </td>
                <td>Mulai Tanggal</td>
                <td>{{ $formData->getIndonesianFormattedDate($formData->leave_history_from) }}</td>
                <td>s/d</td>
                <td>{{ $formData->getIndonesianFormattedDate($formData->leave_history_to) }}</td>
            </tr>


        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td class="section-header" colspan="3">V. ALAMAT SELAMA MENJALANKAN CUTI</td>
            </tr>
            <tr>
                <td>{{ $formData->leave_history_address }}</td>
                <td>Nomor Telepon</td>
                <td>{{ $formData->leave_history_phone }}</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right">Hormat Saya,
                    <br>
                    <br>
                    <br>
                    <span
                        class="pt-3">({{ $formData->user->user_first_name . ' ' . $formData->user->user_last_name }})</span>
                    <br>

                    NIP{{ $formData->user->user_nip }}
                </td>
            </tr>
        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td colspan="4" class="section-header">VI. PERTIMBANGAN ATASAN LANGSUNG</td>
            </tr>
            <tr>
                <td>DISETUJUI</td>
                <td>PERUBAHAN</td>
                <td>DITANGGUHKAN</td>
                <td>TIDAK DISETUJUI</td>
            </tr>
            <tr>
                <td style="text-align: center">{{ $formData->leave_history_status == 'Approved' ? '✓' : '' }}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td style="text-align: right" colspan="4">

                    ({{ $formData->approvedBy->user_first_name . ' ' . $formData->approvedBy->user_last_name }})
                    <br> Keterangan: {{ $formData->leave_history_approval_reason }}
                    <br><br><br>
                    <br>
                    NIP{{ $formData->approvedBy->user_nip }}
                </td>
            </tr>
        </table>

        <table class="table table-bordered mt-1">
            <tr>
                <td colspan="5" class="section-header">VII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI</td>
            </tr>
            <tr>
                <td>DISETUJUI</td>
                <td>PERUBAHAN</td>
                <td>DITANGGUHKAN</td>
                <td>TIDAK DISETUJUI</td>
            </tr>
            <tr>
                <td style="text-align: center">
                    {{ $formData->leave_history_head_of_department_approval == 'Approved' ? '✓' : '' }}</td>
                </td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td style="text-align: right" colspan="4">

                    ({{ $headOfDepartment->user_first_name . ' ' . $headOfDepartment->user_last_name }})
                    <br> Keterangan: {{ $formData->leave_history_head_of_department_approval_reason }}
                    <br><br><br>
                    <br>
                    NIP{{ $headOfDepartment->user_nip }}
                </td>
            </tr>
        </table>
    </div>

    {{-- AdminLTE & Bootstrap Scripts --}}
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
