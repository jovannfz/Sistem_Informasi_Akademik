@php
    $isEdit = isset($mahasiswa);
    $selectedProdiId = old('program_studi_id', $mahasiswa->program_studi_id ?? '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="nama" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama', $mahasiswa->nama ?? '') }}"
               required
               placeholder="Contoh: Ahmad Fauzi"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('nama') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('nama')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nim" class="block text-sm font-medium text-slate-700 mb-1.5">NIM <span class="text-red-500">*</span></label>
        <input type="text"
               id="nim"
               name="nim"
               value="{{ old('nim', $mahasiswa->nim ?? '') }}"
               required
               placeholder="Contoh: 251111001"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('nim') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('nim')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tempat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">Tempat Lahir</label>
        <input type="text"
               id="tempat_lahir"
               name="tempat_lahir"
               value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir ?? '') }}"
               placeholder="Contoh: Malang"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('tempat_lahir') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('tempat_lahir')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Lahir</label>
        <input type="date"
               id="tanggal_lahir"
               name="tanggal_lahir"
               value="{{ old('tanggal_lahir', isset($mahasiswa) && $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('Y-m-d') : '') }}"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('tanggal_lahir') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('tanggal_lahir')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
        <select id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('jenis_kelamin') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email', $mahasiswa->email ?? '') }}"
               required
               placeholder="nim@mhs.ubhinus.ac.id"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('email') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('email')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Telepon</label>
        <input type="text"
               id="no_hp"
               name="no_hp"
               value="{{ old('no_hp', $mahasiswa->no_hp ?? '') }}"
               placeholder="081234567890"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('no_hp') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('no_hp')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="program_studi_id" class="block text-sm font-medium text-slate-700 mb-1.5">Program Studi <span class="text-red-500">*</span></label>
        <select id="program_studi_id"
                name="program_studi_id"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('program_studi_id') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            <option value="">Pilih Program Studi</option>
            @foreach($programStudis as $item)
                <option value="{{ $item->id }}" {{ (string) $selectedProdiId === (string) $item->id ? 'selected' : '' }}>
                    {{ $item->jenjang }} - {{ $item->nama_prodi }}
                </option>
            @endforeach
        </select>
        @error('program_studi_id')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="angkatan" class="block text-sm font-medium text-slate-700 mb-1.5">Angkatan <span class="text-red-500">*</span></label>
        <input type="number"
               id="angkatan"
               name="angkatan"
               min="2000"
               max="{{ date('Y') + 1 }}"
               value="{{ old('angkatan', $mahasiswa->angkatan ?? date('Y')) }}"
               required
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('angkatan') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('angkatan')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Mahasiswa <span class="text-red-500">*</span></label>
        <select id="status"
                name="status"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('status') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            @foreach($statusOptions as $st)
                <option value="{{ $st }}" {{ old('status', $mahasiswa->status ?? 'Aktif') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat</label>
        <textarea id="alamat"
                  name="alamat"
                  rows="3"
                  placeholder="Alamat lengkap mahasiswa"
                  class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('alamat') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">{{ old('alamat', $mahasiswa->alamat ?? '') }}</textarea>
        @error('alamat')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="foto" class="block text-sm font-medium text-slate-700 mb-1.5">Foto Profil (Opsional)</label>
        <input type="file"
               id="foto"
               name="foto"
               accept="image/png,image/jpeg,image/jpg"
               class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100">
        @error('foto')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
        <p class="mt-1 text-xs text-slate-500">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</p>
    </div>
</div>
