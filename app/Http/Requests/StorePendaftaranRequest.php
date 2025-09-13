<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'nullable|exists:users,id',
            // 'uuid' => 'required|uuid|unique:pendaftarans,uuid',
            'name' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|in:L,P',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'instansi' => 'required|string|max:255',
            'kategori' => 'required|string',
            'program_studi' => 'nullable|string|max:255',
            'nim' => 'nullable|string|max:50',
            'kelas' => 'nullable|string',
            'email' => 'required|email|unique:pendaftarans,email',
        ];
    }
}
