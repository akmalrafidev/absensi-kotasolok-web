<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'qr_code_unique_id' => "string|nullable",
            'user_id' => 'required|string',
            'qr_code_id' => 'string|nullable',
            'leave_history_id' => 'string|nullable',
            'attendance_entry_status' => 'required|string',
            'attendance_exit_status' => 'nullable|string',
            'attendance_entry_description' => 'string|nullable',
            'attendance_exit_description' => 'string|nullable',
            'attendance_is_work_outside' => 'boolean|nullable',
            'attendance_entry_time' => 'date|nullable',
            'attendance_exit_time' => 'date|nullable',
            'attendance_entry_lat_record' => 'string|nullable',
            'attendance_exit_lat_record' => 'string|nullable',
            'attendance_entry_long_record' => 'string|nullable',
            'attendance_exit_long_record' => 'string|nullable',
            'attendance_file_evidence' => 'string|nullable',
            'attendance_approved_by' => 'string|nullable',
            'attendance_encrypted_device_id' => 'string|nullable',
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'NIP harus diisi dan tidak boleh kosong.',
            // 'user_email.required' => 'Email harus diisi dan tidak boleh kosong.',
            // 'user_nip.unique' => 'NIP sudah terdaftar pada akun pegawai lain. Pastikan data yang dimasukkan telah benar.',
            // 'user_email.unique' => 'Email sudah terdaftar pada akun pegawai lain. Pastikan data yang dimasukkan telah benar.',
        ];
    }
}
