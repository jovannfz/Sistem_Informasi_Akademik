<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Pengajuan;
use App\Models\RiwayatPengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffPengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_pengajuan')->toString();
        $search = trim($request->string('search')->toString());

        $query = Pengajuan::with(['user', 'mahasiswa'])
            ->latest('tanggal_pengajuan')
            ->latest('id');

        if ($status !== '' && in_array($status, Pengajuan::STATUS_OPTIONS, true)) {
            $query->where('status', $status);
        }

        if ($jenis !== '' && in_array($jenis, Pengajuan::JENIS_OPTIONS, true)) {
            $query->where('jenis_pengajuan', $jenis);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->paginate(12)->withQueryString();

        $counts = [
            'total' => Pengajuan::count(),
            'menunggu' => Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)->count(),
            'diproses' => Pengajuan::where('status', Pengajuan::STATUS_DIPROSES)->count(),
            'disetujui' => Pengajuan::where('status', Pengajuan::STATUS_DISETUJUI)->count(),
            'ditolak' => Pengajuan::where('status', Pengajuan::STATUS_DITOLAK)->count(),
        ];

        return view('staff.pengajuan.index', [
            'pengajuans' => $pengajuans,
            'counts' => $counts,
            'selectedStatus' => $status,
            'selectedJenis' => $jenis,
            'search' => $search,
            'statusOptions' => Pengajuan::STATUS_OPTIONS,
            'jenisOptions' => Pengajuan::JENIS_OPTIONS,
        ]);
    }

    public function riwayat(Request $request): View
    {
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_pengajuan')->toString();
        $search = trim($request->string('search')->toString());

        $processedStatuses = [
            Pengajuan::STATUS_DISETUJUI,
            Pengajuan::STATUS_DITOLAK,
        ];

        $query = Pengajuan::with(['user', 'mahasiswa', 'decider'])
            ->whereIn('status', $processedStatuses)
            ->latest('tanggal_keputusan')
            ->latest('id');

        if ($status !== '' && in_array($status, $processedStatuses, true)) {
            $query->where('status', $status);
        }

        if ($jenis !== '' && in_array($jenis, Pengajuan::JENIS_OPTIONS, true)) {
            $query->where('jenis_pengajuan', $jenis);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->paginate(12)->withQueryString();

        return view('staff.pengajuan.riwayat', [
            'pengajuans' => $pengajuans,
            'selectedStatus' => $status,
            'selectedJenis' => $jenis,
            'search' => $search,
            'processedStatuses' => $processedStatuses,
            'jenisOptions' => Pengajuan::JENIS_OPTIONS,
        ]);
    }

    public function show(Pengajuan $pengajuan): View
    {
        $pengajuan->load(['user', 'mahasiswa', 'decider', 'riwayat.user']);

        return view('staff.pengajuan.show', [
            'pengajuan' => $pengajuan,
        ]);
    }

    public function updateStatus(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in([
                Pengajuan::STATUS_DIPROSES,
                Pengajuan::STATUS_DISETUJUI,
                Pengajuan::STATUS_DITOLAK,
            ])],
            'catatan_admin' => [
                Rule::requiredIf(fn () => $request->input('status') === Pengajuan::STATUS_DITOLAK),
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status keputusan wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'catatan_admin.required' => 'Catatan atau alasan penolakan wajib diisi jika pengajuan ditolak.',
            'catatan_admin.max' => 'Catatan Staff maksimal 1000 karakter.',
        ]);

        $newStatus = $validated['status'];
        $catatan = trim((string) ($validated['catatan_admin'] ?? ''));

        $defaultNotes = [
            Pengajuan::STATUS_DIPROSES => 'Pengajuan sedang diperiksa oleh Staff.',
            Pengajuan::STATUS_DISETUJUI => 'Pengajuan telah disetujui oleh Staff.',
            Pengajuan::STATUS_DITOLAK => 'Pengajuan ditolak oleh Staff.',
        ];

        $historyNote = $catatan !== '' ? $catatan : $defaultNotes[$newStatus];

        DB::transaction(function () use ($request, $pengajuan, $newStatus, $catatan, $historyNote) {
            $updateData = [
                'status' => $newStatus,
                'decided_by' => $request->user()->id,
            ];

            if ($catatan !== '') {
                $updateData['catatan_admin'] = $catatan;
            }

            if (in_array($newStatus, [Pengajuan::STATUS_DISETUJUI, Pengajuan::STATUS_DITOLAK], true)) {
                $updateData['tanggal_keputusan'] = now();
            }

            $pengajuan->update($updateData);

            RiwayatPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'user_id' => $request->user()->id,
                'status' => $newStatus,
                'catatan' => $historyNote,
            ]);

            $notifTitle = match ($newStatus) {
                Pengajuan::STATUS_DIPROSES => 'Pengajuan Sedang Diproses',
                Pengajuan::STATUS_DISETUJUI => 'Pengajuan Disetujui',
                Pengajuan::STATUS_DITOLAK => 'Pengajuan Ditolak',
                default => 'Pembaruan Status Pengajuan',
            };

            $notifMessage = match ($newStatus) {
                Pengajuan::STATUS_DIPROSES => "Pengajuan {$pengajuan->nomor_pengajuan} ({$pengajuan->jenis_pengajuan}) sedang diperiksa oleh Staff.",
                Pengajuan::STATUS_DISETUJUI => "Pengajuan {$pengajuan->nomor_pengajuan} ({$pengajuan->jenis_pengajuan}) telah disetujui oleh Staff.",
                Pengajuan::STATUS_DITOLAK => "Pengajuan {$pengajuan->nomor_pengajuan} ({$pengajuan->jenis_pengajuan}) ditolak oleh Staff.",
                default => "Status pengajuan {$pengajuan->nomor_pengajuan} diperbarui menjadi {$newStatus}.",
            };

            if ($catatan !== '') {
                $notifMessage .= " Catatan: {$catatan}";
            }

            Notification::create([
                'user_id' => $pengajuan->user_id,
                'pengajuan_id' => $pengajuan->id,
                'judul' => $notifTitle,
                'pesan' => $notifMessage,
                'status' => $newStatus,
            ]);
        });

        return redirect()->route('staff.pengajuan.show', $pengajuan)
            ->with('success', "Status pengajuan {$pengajuan->nomor_pengajuan} berhasil diperbarui menjadi {$newStatus}.");
    }
}
