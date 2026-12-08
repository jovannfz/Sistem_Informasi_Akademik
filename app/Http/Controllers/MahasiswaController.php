<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $prodi = (string) $request->query('program_studi', '');
        $status = (string) $request->query('status', '');

        $mahasiswas = Mahasiswa::with('programStudi')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nim', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($prodi !== '', function ($query) use ($prodi) {
                $query->where(function ($sub) use ($prodi) {
                    $sub->where('program_studi_id', $prodi)
                        ->orWhere('program_studi', $prodi);
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', [
            'mahasiswas' => $mahasiswas,
            'search' => $search,
            'prodi' => $prodi,
            'status' => $status,
            'programStudis' => ProgramStudi::orderBy('nama_prodi')->get(),
            'statusOptions' => Mahasiswa::STATUS_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('mahasiswa.create', [
            'programStudis' => ProgramStudi::orderBy('nama_prodi')->get(),
            'statusOptions' => Mahasiswa::STATUS_OPTIONS,
        ]);
    }

    public function store(StoreMahasiswaRequest $request): RedirectResponse
    {
        $data = $this->resolveProgramStudi($request->validated());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa): View
    {
        $mahasiswa->load(['programStudi', 'akademiks' => fn ($q) => $q->orderBy('semester')->orderBy('kode_mk')]);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'programStudis' => ProgramStudi::orderBy('nama_prodi')->get(),
            'statusOptions' => Mahasiswa::STATUS_OPTIONS,
        ]);
    }

    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $data = $this->resolveProgramStudi($request->validated());

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function resolveProgramStudi(array $data): array
    {
        if (! empty($data['program_studi_id'])) {
            $prodi = ProgramStudi::find($data['program_studi_id']);
            if ($prodi) {
                $data['program_studi'] = $prodi->nama_prodi;
            }
        } elseif (! empty($data['program_studi'])) {
            $prodi = ProgramStudi::where('nama_prodi', $data['program_studi'])->first();
            $data['program_studi_id'] = $prodi?->id;
        }

        return $data;
    }
}
