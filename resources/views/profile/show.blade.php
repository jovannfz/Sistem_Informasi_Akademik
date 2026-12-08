@extends('layouts.app')

@section('title', 'Profil Saya - SIM Mahasiswa')
@section('breadcrumb', 'Profil Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Profil Pengguna</h4>
        <p class="text-muted small mb-0">Informasi akun yang sedang masuk.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card-modern overflow-hidden" style="max-width: 720px;">
    <div class="p-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%); border-color: var(--border-subtle) !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                 style="width: 64px; height: 64px; font-size: 1.4rem; background: linear-gradient(135deg, #4f46e5, #6366f1);">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <span class="badge rounded-pill {{ $user->isAdmin() ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-primary-subtle text-primary-emphasis border border-primary-subtle' }}">
                    {{ $user->isAdmin() ? 'Staf (Admin)' : 'Mahasiswa' }}
                </span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </button>
        </form>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-sm-6">
                <div class="small text-muted mb-1">Nama</div>
                <div class="fw-semibold">{{ $user->name }}</div>
            </div>
            <div class="col-sm-6">
                <div class="small text-muted mb-1">NRP</div>
                <div class="fw-semibold">{{ $user->nrp ?: '-' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="small text-muted mb-1">Prodi</div>
                <div class="fw-semibold">{{ $user->prodi ?: '-' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="small text-muted mb-1">Email</div>
                <div class="fw-semibold">{{ $user->email }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
