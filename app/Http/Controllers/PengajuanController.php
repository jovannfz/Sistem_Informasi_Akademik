<?php
namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Notification;
use App\Models\Pengajuan;
use App\Models\RiwayatPengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PengajuanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return redirect()->route('staff.pengajuan.index');
        }

        $recentCount = Pengajuan::where('user_id', $user->id)->count();
        $pendingCount = Pengajuan::where('user_id', $user->id)
            ->whereIn('status', [Pengajuan::STATUS_MENUNGGU, Pengajuan::STATUS_DIPROSES])
            ->count();

        return view('pengajuan.index', [
            'user' => $user,
            'jenisOptions' => Pengajuan::JENIS_OPTIONS,
            'recentCount' => $recentCount,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function riwayat(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return redirect()->route('staff.pengajuan.riwayat');
        }

        $status = $request->string('status')->toString();

        $query = Pengajuan::where('user_id', $user->id)
            ->latest('tanggal_pengajuan')
            ->latest('id');

        if ($status !== '' && in_array($status, Pengajuan::STATUS_OPTIONS, true)) {
            $query->where('status', $status);
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('pengajuan.riwayat', [
            'pengajuans' => $pengajuans,
            'selectedStatus' => $status,
            'statusOptions' => Pengajuan::STATUS_OPTIONS,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return redirect()->route('staff.pengajuan.index')
                ->with('error', 'Halaman buat pengajuan hanya tersedia untuk akun mahasiswa.');
        }

        return view('pengajuan.create', [
            'user' => $user,
            'jenisOptions' => Pengajuan::JENIS_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            abort(403, 'Hanya mahasiswa yang dapat mengirim pengajuan.');
        }

        $validated = $request->validate([
            'jenis_pengajuan' => ['required', 'string', Rule::in(Pengajuan::JENIS_OPTIONS)],
            'alasan' => ['required', 'string', 'min:10', 'max:2000'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'jenis_pengajuan.required' => 'Jenis pengajuan wajib dipilih.',
            'jenis_pengajuan.in' => 'Jenis pengajuan yang dipilih tidak valid.',
            'alasan.required' => 'Alasan pengajuan wajib diisi.',
            'alasan.min' => 'Alasan pengajuan minimal 10 karakter.',
            'alasan.max' => 'Alasan pengajuan maksimal 2000 karakter.',
            'lampiran.file' => 'Lampiran harus berupa file yang valid.',
            'lampiran.mimes' => 'Lampiran hanya boleh berformat PDF, JPG, JPEG, atau PNG.',
            'lampiran.max' => 'Ukuran file lampiran maksimal 2 MB.',
        ]);

        $lampiranPath = null;
        $lampiranNama = null;

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $lampiranPath = $file->store('pengajuan', 'local');
            $lampiranNama = $file->getClientOriginalName();
        }

        $mahasiswa = Mahasiswa::query()
            ->when($user->nrp, fn ($q) => $q->where('nim', $user->nrp))
            ->orWhere('email', $user->email)
            ->first();

        $pengajuan = DB::transaction(function () use ($user, $mahasiswa, $validated, $lampiranPath, $lampiranNama) {
            $pengajuan = Pengajuan::create([
                'nomor_pengajuan' => Pengajuan::generateNomorPengajuan(),
                'user_id' => $user->id,
                'mahasiswa_id' => $mahasiswa?->id,
                'nama_mahasiswa' => $user->name,
                'nim' => $user->nrp ?: ($mahasiswa?->nim ?? '-'),
                'jenis_pengajuan' => $validated['jenis_pengajuan'],
                'alasan' => $validated['alasan'],
                'lampiran' => $lampiranPath,
                'lampiran_nama' => $lampiranNama,
                'status' => Pengajuan::STATUS_MENUNGGU,
                'tanggal_pengajuan' => now(),
            ]);

            RiwayatPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'user_id' => $user->id,
                'status' => Pengajuan::STATUS_MENUNGGU,
                'catatan' => 'Pengajuan berhasil dikirim oleh mahasiswa dan menunggu pemeriksaan Staff.',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'pengajuan_id' => $pengajuan->id,
                'judul' => 'Pengajuan Berhasil Dikirim',
                'pesan' => "Pengajuan {$pengajuan->nomor_pengajuan} ({$pengajuan->jenis_pengajuan}) berhasil dikirim dan sedang menunggu pemeriksaan Staff.",
                'status' => Pengajuan::STATUS_MENUNGGU,
            ]);

            return $pengajuan;
        });

        return redirect()->route('pengajuan.show', $pengajuan)
            ->with('success', "Pengajuan {$pengajuan->nomor_pengajuan} berhasil dikirim kepada Staff.");
    }

    public function show(Request $request, Pengajuan $pengajuan): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return redirect()->route('staff.pengajuan.show', $pengajuan);
        }

        if ($pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk melihat pengajuan milik mahasiswa lain.');
        }

        $pengajuan->load(['user', 'mahasiswa', 'decider', 'riwayat.user']);

        return view('pengajuan.show', [
            'pengajuan' => $pengajuan,
        ]);
    }

    public function lampiran(Request $request, Pengajuan $pengajuan): Response
    {
        $user = $request->user();

        if (! $user->isStaff() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses lampiran ini.');
        }

        if (! $pengajuan->lampiran || ! Storage::disk('local')->exists($pengajuan->lampiran)) {
            abort(404, 'Dokumen lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->response($pengajuan->lampiran, $pengajuan->lampiran_nama);
    }
}
