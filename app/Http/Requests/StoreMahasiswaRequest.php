<?php
namespace App\Http\Requests;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9]+$/', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:120'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:mahasiswa,email'],
            'program_studi_id' => ['required_without:program_studi', 'nullable', 'exists:program_studi,id'],
            'program_studi' => ['required_without:program_studi_id', 'nullable', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(Mahasiswa::STATUS_OPTIONS)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nim.regex' => 'NIM hanya boleh berisi huruf dan angka.',
            'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email mahasiswa sudah terdaftar.',
            'program_studi_id.required_without' => 'Program studi wajib dipilih.',
            'program_studi_id.exists' => 'Program studi tidak valid.',
            'program_studi.required_without' => 'Program studi wajib dipilih.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'angkatan.integer' => 'Tahun angkatan harus berupa angka.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_hp.regex' => 'Nomor telepon hanya boleh berisi angka, +, -, atau spasi.',
            'status.required' => 'Status mahasiswa wajib dipilih.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
