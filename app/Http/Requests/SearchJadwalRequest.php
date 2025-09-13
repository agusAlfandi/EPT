<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchJadwalRequest extends FormRequest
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
            'judul_jadwal' => 'nullable|string|max:255',
            'tgl_awal' => 'nullable|string|max:255', // Changed from date to string to handle partial dates
            'tgl_akhir' => 'nullable|string|max:255', // Changed from date to string to handle partial dates
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'page' => 'nullable|integer|min:1',
            'count' => 'nullable|integer|min:1',
            'start' => 'nullable|integer|min:0',
            'per_page' => 'nullable|integer|min:1',
        ];
    }
}
