<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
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
            "nama" => "nullable|string|max:255",
            "tempat_lahir" => "nullable|string|max:255",
            "tanggal_lahir" => "nullable|date",
            "jenis_kelamin" => "nullable|string",
            "alamat" => "nullable|string|max:500",
            "no_telepon" => "nullable|string|max:16",
            "asal_sekolah" => "nullable|string|max:255",
            "program_studi" => "nullable|string|max:255",
            "email" => "nullable|email|max:255",
        ];
    }
}
