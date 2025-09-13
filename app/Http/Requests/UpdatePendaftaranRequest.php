<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePendaftaranRequest extends FormRequest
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
        // Get the current pendaftaran record by UUID
        $pendaftaran = \App\Models\Pendaftaran::where('uuid', $this->route('uuid'))->first();

        return [
            'uuid' => 'required|uuid|exists:pendaftarans,uuid',
            'name' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|in:L,P',
            'alamat' => 'required|string|max:500',
            'no_telepon' => 'required|string',
            'instansi' => 'required|string|max:255',
            'email' => 'required|email|unique:pendaftarans,email,' . ($pendaftaran ? $pendaftaran->id : ''),
            'kategori' => 'required|string',
            'program_studi' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'kelas' => 'nullable|string',
        ];
    }
}
