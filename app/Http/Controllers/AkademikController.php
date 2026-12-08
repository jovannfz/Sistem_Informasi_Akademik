<?php
namespace App\Http\Controllers;

use App\Models\Akademik;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkademikController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $semester = (string) $request->query('semester', '');
        $tahunAkademik = (string) $request->query('tahun_akademik', '');
        $status = (string) $request->query('status_perkuliahan', '');

        $query = Akademik::with(['mahasiswa.programStudi'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_mk', 'like', "%{$search}%")
                        ->orWhere('nama_mk', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', function ($mhs) use ($search) {
                            $mhs->where('nama', 'like', "%{$search}%")
                                ->orWhere('nim', 'like', "%{$search}%");
                        });
                });
            })
            ->when($semester !== '', fn ($q) => $q->where('semester', (int) $semester))
            ->when($tahunAkademik !== '', fn ($q) => $q->where('tahun_akademik', $tahunAkademik))
            ->when($status !== '', fn ($q) => $q->where('status_perkuliahan', $status));

        $akademiks = (clone $query)
            ->orderByDesc('tahun_akademik')
            ->orderBy('semester')
            ->orderBy('kode_mk')
            ->paginate(10)
            ->withQueryString();

        $totalCatatan = Akademik::count();
        $rataRataIp = Akademik::whereNotNull('ip_semester')->avg('ip_semester');
        $totalSks = Akademik::sum('sks');
        $tahunAkademikOptions = Akademik::select('tahun_akademik')
            ->distinct()
            ->orderByDesc('tahun_akademik')
            ->pluck('tahun_akademik');

        return view('akademik.index', [
            'akademiks' => $akademiks,
            'search' => $search,
            'semester' => $semester,
            'tahunAkademik' => $tahunAkademik,
            'status' => $status,
            'tahunAkademikOptions' => $tahunAkademikOptions,
            'statusOptions' => Akademik::STATUS_PERKULIAHAN_OPTIONS,
            'totalCatatan' => $totalCatatan,
            'rataRataIp' => $rataRataIp ? number_format((float) $rataRataIp, 2) : '0.00',
            'totalSks' => $totalSks,
        ]);
    }

    public function mahasiswaIndex(Request $request): View
    {
        $user = $request->user();
        $selectedSemester = (string) $request->query('semester', '');

        $mahasiswa = Mahasiswa::with('programStudi')
            ->where(function ($q) use ($user) {
                if ($user->nrp) {
                    $q->where('nim', $user->nrp);
                }
                $q->orWhere('email', $user->email);
            })
            ->first();

        $allAkademiks = $mahasiswa
            ? $mahasiswa->akademiks()
                ->orderByDesc('tahun_akademik')
                ->orderBy('semester')
                ->get()
            : collect();

        $maxSemester = (int) ($allAkademiks->max('semester') ?? 1);

        $akademiks = $selectedSemester !== ''
            ? $allAkademiks->where('semester', (int) $selectedSemester)->values()
            : $allAkademiks;

        $rataRataIp = $akademiks->whereNotNull('ip_semester')->avg('ip_semester');

        return view('mahasiswa.nilai', [
            'mahasiswa' => $mahasiswa,
            'akademiks' => $akademiks,
            'maxSemester' => $maxSemester,
            'selectedSemester' => $selectedSemester,
            'totalCatatan' => $akademiks->count(),
            'rataRataIp' => $rataRataIp ? number_format((float) $rataRataIp, 2) : '0.00',
            'totalSks' => $akademiks->sum('sks'),
        ]);
    }

    public function create(): View
    {
        return view('akademik.create', [
            'mahasiswas' => Mahasiswa::orderBy('nama')->get(),
            'statusOptions' => Akademik::STATUS_PERKULIAHAN_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAkademik($request);
        $validated['kode_mk'] = $validated['kode_mk'] ?? ('SEM-' . $validated['semester']);
        $validated['nama_mk'] = $validated['nama_mk'] ?? ('Semester ' . $validated['semester']);
        $validated['nilai_angka'] = $validated['nilai_angka'] ?? 0;
        $validated['nilai_huruf'] = '-';

        Akademik::create($validated);

        return redirect()->route('akademik.index')
            ->with('success', 'Nilai IP mahasiswa berhasil ditambahkan.');
    }

    public function edit(Akademik $akademik): View
    {
        return view('akademik.edit', [
            'akademik' => $akademik,
            'mahasiswas' => Mahasiswa::orderBy('nama')->get(),
            'statusOptions' => Akademik::STATUS_PERKULIAHAN_OPTIONS,
        ]);
    }

    public function update(Request $request, Akademik $akademik): RedirectResponse
    {
        $validated = $this->validateAkademik($request);
        $validated['kode_mk'] = $validated['kode_mk'] ?? ('SEM-' . $validated['semester']);
        $validated['nama_mk'] = $validated['nama_mk'] ?? ('Semester ' . $validated['semester']);
        $validated['nilai_angka'] = $validated['nilai_angka'] ?? $akademik->nilai_angka ?? 0;
        $validated['nilai_huruf'] = $akademik->nilai_huruf ?: '-';

        $akademik->update($validated);

        return redirect()->route('akademik.index')
            ->with('success', 'Nilai IP mahasiswa berhasil diperbarui.');
    }

    public function destroy(Akademik $akademik): RedirectResponse
    {
        $akademik->delete();

        return redirect()->route('akademik.index')
            ->with('success', 'Data akademik mahasiswa berhasil dihapus.');
    }

    private function validateAkademik(Request $request): array
    {
        return $request->validate([
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'tahun_akademik' => ['required', 'string', 'max:20'],
            'status_perkuliahan' => ['required', Rule::in(Akademik::STATUS_PERKULIAHAN_OPTIONS)],
            'kode_mk' => ['nullable', 'string', 'max:20'],
            'nama_mk' => ['nullable', 'string', 'max:120'],
            'sks' => ['required', 'integer', 'min:1', 'max:24'],
            'nilai_angka' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'ip_semester' => ['required', 'numeric', 'min:0', 'max:4'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'mahasiswa_id.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_id.exists' => 'Mahasiswa tidak ditemukan.',
            'semester.required' => 'Semester wajib dipilih.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'status_perkuliahan.required' => 'Status perkuliahan wajib dipilih.',
            'sks.required' => 'Jumlah SKS wajib diisi.',
            'ip_semester.required' => 'Nilai IP Semester wajib diisi.',
            'ip_semester.min' => 'Nilai IP Semester minimal 0.00.',
            'ip_semester.max' => 'Nilai IP Semester maksimal 4.00.',
        ]);
    }
}
