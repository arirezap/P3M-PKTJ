@extends('layouts.admin')

@section('title', 'Pengaturan Rubrik Penilaian')
@section('breadcrumb', 'Pengaturan / Rubrik Penilaian')

@section('content')
@php
    $initialCriteria = old('criteria');
    if (!is_array($initialCriteria) || $initialCriteria === []) {
        $initialCriteria = collect($criteria)->map(fn ($item) => [
            'nama' => $item['nama'] ?? '',
            'bobot' => (int) ($item['bobot'] ?? 0),
            'desc' => $item['desc'] ?? '',
        ])->values()->all();
    } else {
        $initialCriteria = collect($initialCriteria)->map(fn ($item) => [
            'nama' => (string) ($item['nama'] ?? ''),
            'bobot' => (int) ($item['bobot'] ?? 0),
            'desc' => (string) ($item['desc'] ?? ''),
        ])->values()->all();
    }
@endphp

<div class="space-y-6"
     x-data="{
        items: @js($initialCriteria),
        addItem() {
            if (this.items.length >= 15) return;
            this.items.push({ nama: '', bobot: 0, desc: '' });
        },
        removeItem(idx) {
            if (this.items.length <= 1) return;
            this.items.splice(idx, 1);
        },
        moveUp(idx) {
            if (idx <= 0) return;
            const temp = this.items[idx - 1];
            this.items[idx - 1] = this.items[idx];
            this.items[idx] = temp;
        },
        moveDown(idx) {
            if (idx >= this.items.length - 1) return;
            const temp = this.items[idx + 1];
            this.items[idx + 1] = this.items[idx];
            this.items[idx] = temp;
        },
        get totalWeight() {
            return this.items.reduce((sum, item) => sum + (parseInt(item.bobot, 10) || 0), 0);
        },
        get isWeightExact() {
            return this.totalWeight === 100;
        },
        get allNamesValid() {
            return this.items.length >= 1 && this.items.every(item => String(item.nama || '').trim().length >= 3);
        },
        get canSubmit() {
            return this.isWeightExact && this.allNamesValid;
        }
     }">

    <!-- Header Halaman -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">
                Pengaturan Rubrik Penilaian Dinamis
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-3xl leading-5">
                Kelola kriteria dan bobot persentase penilaian untuk setiap tahap dan jenis kegiatan. Penilaian yang sudah selesai tetap terkunci pada rekaman rubrik saat dinilai.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.settings.rubrics.reset') }}"
              onsubmit="return confirm('Kembalikan daftar kriteria dan bobot pada paket ini ke standar baku P3M PKTJ?');"
              class="m-0 flex-shrink-0">
            @csrf
            <input type="hidden" name="tahap" value="{{ $activeStage }}">
            <input type="hidden" name="jenis" value="{{ $activeType }}">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors cursor-pointer leading-4">
                <span>Kembalikan Standar Baku</span>
            </button>
        </form>
    </div>

    <!-- Umpan Balik Status -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium leading-5">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm space-y-1 leading-5">
            <strong class="font-bold block">Mohon periksa kembali isian rubrik:</strong>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ringkasan 6 Paket Rubrik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($summaries as $summary)
            @php
                $isCurrent = ($summary['tahap'] === $activeStage && $summary['jenis'] === $activeType);
            @endphp
            <a href="{{ route('admin.settings.rubrics.index', ['tahap' => $summary['tahap'], 'jenis' => $summary['jenis']]) }}"
               class="p-4 rounded-2xl border transition-colors flex items-center justify-between gap-3 min-h-[44px] {{ $isCurrent ? 'bg-[#0B2A59] border-[#0B2A59] text-white shadow-sm' : 'bg-white border-slate-200 text-slate-800 hover:border-[#0B2A59]' }}">
                <div class="space-y-1 min-w-0">
                    <div class="text-xs font-bold leading-4 truncate {{ $isCurrent ? 'text-amber-300' : 'text-[#0B2A59]' }}">
                        {{ $summary['tahap_label'] }}
                    </div>
                    <div class="text-sm font-semibold leading-5 truncate">
                        {{ $summary['jenis_label'] }}
                    </div>
                </div>
                <div class="text-right flex-shrink-0">
                    <span class="block text-xs font-bold leading-4 {{ $isCurrent ? 'text-white' : 'text-slate-900' }}">
                        {{ $summary['count'] }} Kriteria
                    </span>
                    <span class="block text-xs leading-4 {{ $isCurrent ? 'text-blue-100' : 'text-slate-500' }}">
                        Bobot {{ $summary['total_bobot'] }}%
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Pemilih Tab Tahap & Jenis Kegiatan + Editor Paket -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-200 bg-slate-50 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($stages as $stageKey => $stageLabel)
                    <a href="{{ route('admin.settings.rubrics.index', ['tahap' => $stageKey, 'jenis' => $activeType]) }}"
                       class="inline-flex items-center justify-center px-4 py-2 min-h-[44px] rounded-xl text-xs font-semibold transition-colors leading-4 {{ $activeStage === $stageKey ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                        Tahap {{ $stageLabel }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @foreach ($types as $typeKey => $typeLabel)
                    <a href="{{ route('admin.settings.rubrics.index', ['tahap' => $activeStage, 'jenis' => $typeKey]) }}"
                       class="inline-flex items-center justify-center px-4 py-2 min-h-[44px] rounded-xl text-xs font-semibold transition-colors leading-4 {{ $activeType === $typeKey ? 'bg-[#0B2A59] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                        {{ $typeLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.rubrics.update') }}" class="p-4 sm:p-6 space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="tahap" value="{{ $activeStage }}">
            <input type="hidden" name="jenis" value="{{ $activeType }}">

            <!-- Bilah Status Total Bobot -->
            <div class="p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors"
                 :class="isWeightExact ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : 'bg-amber-50 border-amber-300 text-amber-950'">
                <div class="space-y-1">
                    <div class="text-sm font-bold leading-5">
                        Paket Aktif: Tahap {{ $stages[$activeStage] }} &middot; {{ $types[$activeType] }}
                    </div>
                    <p class="text-xs leading-4" x-show="isWeightExact">
                        Total bobot seluruh kriteria sudah tepat 100%. Perubahan siap disimpan.
                    </p>
                    <p class="text-xs font-medium leading-4" x-show="!isWeightExact" x-cloak>
                        Total bobot wajib tepat 100% sebelum disimpan.
                        <span x-show="totalWeight < 100">Kurang <strong x-text="100 - totalWeight"></strong>%.</span>
                        <span x-show="totalWeight > 100">Berlebih <strong x-text="totalWeight - 100"></strong>%.</span>
                    </p>
                </div>

                <div class="flex items-center gap-3 flex-shrink-0">
                    <div class="px-4 py-2 rounded-xl font-bold text-sm leading-5 border"
                         :class="isWeightExact ? 'bg-emerald-600 border-emerald-700 text-white' : 'bg-amber-600 border-amber-700 text-white'">
                        Total Bobot: <span x-text="totalWeight">100</span>% / 100%
                    </div>
                </div>
            </div>

            <!-- Daftar Kriteria yang Dapat Diedit -->
            <div class="space-y-4">
                <template x-for="(item, idx) in items" :key="idx">
                    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#0B2A59] text-white text-xs font-bold flex items-center justify-center flex-shrink-0"
                                      x-text="idx + 1"></span>
                                <span class="text-sm font-bold text-slate-900 leading-5">
                                    Kriteria Penilaian <span x-text="idx + 1"></span>
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="moveUp(idx)"
                                        :disabled="idx === 0"
                                        class="px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer leading-4">
                                    Naik
                                </button>
                                <button type="button"
                                        @click="moveDown(idx)"
                                        :disabled="idx === items.length - 1"
                                        class="px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer leading-4">
                                    Turun
                                </button>
                                <button type="button"
                                        @click="removeItem(idx)"
                                        :disabled="items.length <= 1"
                                        class="px-3 py-2 min-h-[44px] rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700 hover:bg-rose-100 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer leading-4">
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-9 space-y-1">
                                <label :for="'criteria-name-' + idx" class="block text-xs font-bold text-slate-700 leading-4">
                                    Nama Kriteria <span class="text-rose-600">*</span>
                                </label>
                                <input :id="'criteria-name-' + idx"
                                       type="text"
                                       :name="'criteria[' + idx + '][nama]'"
                                       x-model="item.nama"
                                       required
                                       maxlength="160"
                                       placeholder="Contoh: Ketajaman Perumusan Masalah"
                                       class="w-full px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:border-[#0B2A59] focus:ring-[#0B2A59] leading-5">
                            </div>

                            <div class="md:col-span-3 space-y-1">
                                <label :for="'criteria-weight-' + idx" class="block text-xs font-bold text-slate-700 leading-4">
                                    Bobot (%) <span class="text-rose-600">*</span>
                                </label>
                                <input :id="'criteria-weight-' + idx"
                                       type="number"
                                       min="1"
                                       max="100"
                                       step="1"
                                       :name="'criteria[' + idx + '][bobot]'"
                                       x-model.number="item.bobot"
                                       required
                                       class="w-full px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 bg-white text-sm font-bold text-[#0B2A59] focus:border-[#0B2A59] focus:ring-[#0B2A59] leading-5">
                            </div>

                            <div class="md:col-span-12 space-y-1">
                                <label :for="'criteria-desc-' + idx" class="block text-xs font-bold text-slate-700 leading-4">
                                    Keterangan &amp; Indikator Penilaian
                                </label>
                                <textarea :id="'criteria-desc-' + idx"
                                          rows="2"
                                          :name="'criteria[' + idx + '][desc]'"
                                          x-model="item.desc"
                                          maxlength="1000"
                                          placeholder="Jelaskan indikator mutu yang dinilai pada kriteria ini..."
                                          class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 focus:border-[#0B2A59] focus:ring-[#0B2A59] leading-5"></textarea>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Tombol Tambah & Simpan -->
            <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <button type="button"
                        @click="addItem()"
                        :disabled="items.length >= 15"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 min-h-[44px] rounded-xl border border-[#0B2A59] bg-white hover:bg-blue-50 text-xs font-bold text-[#0B2A59] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer leading-4">
                    <span>Tambah Kriteria</span>
                </button>

                <button type="submit"
                        :disabled="!canSubmit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 min-h-[44px] rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-xs sm:text-sm font-bold text-white transition-colors disabled:bg-slate-300 disabled:text-slate-600 disabled:cursor-not-allowed cursor-pointer leading-5">
                    <span>Simpan Rubrik Penilaian</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
