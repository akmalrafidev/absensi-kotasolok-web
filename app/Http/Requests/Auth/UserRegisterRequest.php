<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class UserRegisterRequest extends FormRequest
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
            'user_nip' => 'required|string|unique:users',
            'user_password' => 'required|string|max:255',
            'office_id' => 'required',
            'user_first_name' => 'required|string|max:255',
            'user_last_name' => 'required|string|max:255',
            'user_email' => 'required|string|max:255|unique:users,user_email',
            'user_phone_number' => 'required|string|max:255',
            'user_job_title' => 'required|string|max:255',
            'user_work_unit' => 'required|string|max:255',
            'user_photo_url' => 'required|string|max:255',

        ];
    }

    public function messages() {
        return [
            'user_nip.required' => 'NIP harus diisi dan tidak boleh kosong..',
            'user_email.required' => 'Email harus diisi dan tidak boleh kosong.',
            'user_nip.unique' => 'NIP sudah terdaftar pada akun pegawai lain. Pastikan data yang dimasukkan telah benar.',
            'user_email.unique' => 'Email sudah terdaftar pada akun pegawai lain. Pastikan data yang dimasukkan telah benar.',
        ];
    }
}
