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
            "name" => "nullable|string|max:255",
            "tempat_lahir" => "nullable|string|max:255",
            "tanggal_lahir" => "nullable|string|max:255",
            "jenis_kelamin" => "nullable|string|in:L,P,l,p",  // Accept both uppercase and lowercase
            "alamat" => "nullable|string|max:500",
            "no_telepon" => "nullable|string|max:16",
            "instansi" => "nullable|string|max:255",
            "email" => "nullable|string|max:255",
            "kategori" => "nullable|string|max:255",
            "program_studi" => "nullable|string|max:255",
            "nim" => "nullable|string|max:255",
            "kelas" => "nullable|string|max:255",
        ];
    }
}
