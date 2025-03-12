<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceWithInterferenceRequest extends FormRequest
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
            'attendance_entry_status' => 'required|in:On Time,Late,On Hold,Invalid',
            'attendance_entry_description' => 'required|string|max:255',
            'attendance_entry_time' => 'required|date_format:Y-m-d H:i:s',
            'attendance_file_evidence' => 'required|file|mimes:pdf,docx,jpeg,png|max:2048',
            'attendance_approved_by' => 'string|max:255',
            'attendance_encrypted_device_id' => 'required|string|max:255',
            'attendance_is_work_outside' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'attendance_entry_status.required' => 'The attendance entry status is required.',
                'attendance_entry_status.in' => 'The attendance entry status must be one of: On Time, Late, On Hold, Invalid.',
                'attendance_entry_description.required' => 'The attendance entry description is required.',
                'attendance_entry_time.required' => 'The attendance entry time is required.',
                'attendance_entry_time.date_format' => 'The attendance entry time must follow the format Y-m-d H:i:s.',
                'attendance_entry_lat_record.required' => 'The latitude record is required.',
                'attendance_entry_long_record.required' => 'The longitude record is required.',
                'attendance_file_evidence.required' => 'The file evidence is required.',
                'attendance_file_evidence.mimes' => 'The file evidence must be a file of type: pdf, docx, jpg, png.',
                'attendance_file_evidence.max' => 'The file evidence size must not exceed 2MB.',
                'attendance_approved_by.required' => 'The approved by field is required.',
                'attendance_encrypted_device_id.required' => 'The encrypted device ID is required.',

        ];
    }
}
