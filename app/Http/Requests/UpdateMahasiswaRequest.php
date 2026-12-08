<?php
namespace App\Http\Requests;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $mahasiswaId = $this->route('mahasiswa')?->id ?? $this->route('mahasiswa');

        return [
            'nim' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswaId),
            ],
            'nama' => ['required', 'string', 'max:120'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('mahasiswa', 'email')->ignore($mahasiswaId),
            ],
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
        return (new StoreMahasiswaRequest())->messages();
    }
}
