<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label for="mahasiswa_id" class="block text-sm font-medium text-slate-700 mb-1.5">Mahasiswa <span class="text-red-500">*</span></label>
        <select id="mahasiswa_id"
                name="mahasiswa_id"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('mahasiswa_id') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            <option value="">Pilih Mahasiswa</option>
            @foreach($mahasiswas as $mhs)
                <option value="{{ $mhs->id }}" {{ (string) old('mahasiswa_id', $akademik->mahasiswa_id ?? '') === (string) $mhs->id ? 'selected' : '' }}>
                    {{ $mhs->nim }} - {{ $mhs->nama }}
                </option>
            @endforeach
        </select>
        @error('mahasiswa_id')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="semester" class="block text-sm font-medium text-slate-700 mb-1.5">Semester <span class="text-red-500">*</span></label>
        <select id="semester"
                name="semester"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('semester') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            <option value="">Pilih Semester</option>
            @for($i = 1; $i <= 14; $i++)
                <option value="{{ $i }}" {{ (string) old('semester', $akademik->semester ?? '') === (string) $i ? 'selected' : '' }}>
                    Semester {{ $i }}
                </option>
            @endfor
        </select>
        @error('semester')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tahun_akademik" class="block text-sm font-medium text-slate-700 mb-1.5">Tahun Akademik <span class="text-red-500">*</span></label>
        <input type="text"
               id="tahun_akademik"
               name="tahun_akademik"
               value="{{ old('tahun_akademik', $akademik->tahun_akademik ?? '2026/2027 Ganjil') }}"
               required
               placeholder="2026/2027 Ganjil"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('tahun_akademik') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('tahun_akademik')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sks" class="block text-sm font-medium text-slate-700 mb-1.5">SKS <span class="text-red-500">*</span></label>
        <input type="number"
               id="sks"
               name="sks"
               min="1"
               max="24"
               value="{{ old('sks', $akademik->sks ?? 24) }}"
               required
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('sks') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('sks')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="ip_semester" class="block text-sm font-medium text-slate-700 mb-1.5">Nilai IP Semester (0.00 - 4.00) <span class="text-red-500">*</span></label>
        <input type="number"
               step="0.01"
               id="ip_semester"
               name="ip_semester"
               min="0"
               max="4"
               value="{{ old('ip_semester', $akademik->ip_semester ?? '') }}"
               required
               placeholder="Masukkan Nilai IP"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('ip_semester') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('ip_semester')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status_perkuliahan" class="block text-sm font-medium text-slate-700 mb-1.5">Status Perkuliahan <span class="text-red-500">*</span></label>
        <select id="status_perkuliahan"
                name="status_perkuliahan"
                required
                class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('status_perkuliahan') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            <option value="">Pilih Status</option>
            @foreach($statusOptions as $st)
                <option value="{{ $st }}" {{ old('status_perkuliahan', $akademik->status_perkuliahan ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        @error('status_perkuliahan')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Akademik</label>
        <input type="text"
               id="catatan"
               name="catatan"
               value="{{ old('catatan', $akademik->catatan ?? '') }}"
               placeholder="Opsional, misal: Lulus dengan predikat baik"
               class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('catatan') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
        @error('catatan')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
