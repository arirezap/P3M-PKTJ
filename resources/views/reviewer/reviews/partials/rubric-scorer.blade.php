@php
    $weightsMap = collect($rubric)->mapWithKeys(fn ($item) => [$item['key'] => (int) $item['bobot']])->all();
    $initialScores = collect($rubric)->mapWithKeys(function ($item) use ($savedScores) {
        $key = $item['key'];
        $val = old($key, $savedScores[$key] ?? null);
        return [$key => ($val !== null && $val !== '') ? (int) $val : null];
    })->all();
@endphp

<div x-data="{
    weights: @js($weightsMap),
    scores: @js($initialScores),
    totalCriteria: {{ count($rubric) }},
    weightedScore(key) {
        const score = Number(this.scores[key] || 0);
        const weight = Number(this.weights[key] || 0) / 100;
        return (score * weight).toFixed(2);
    },
    get filledCount() {
        return Object.values(this.scores).filter(v => v !== null && v !== '').length;
    },
    get grandTotal() {
        let sum = 0;
        for (const [key, weight] of Object.entries(this.weights)) {
            const score = Number(this.scores[key] || 0);
            sum += score * (Number(weight) / 100);
        }
        return sum;
    },
    get qualificationLabel() {
        if (this.filledCount === 0) return 'Menunggu Penilaian';
        if (this.grandTotal >= 5.5) return 'Sangat Baik / Baik';
        if (this.grandTotal >= 4.0) return 'Cukup / Perlu Revisi';
        return 'Kurang / Sangat Kurang';
    },
    get qualificationClass() {
        if (this.filledCount === 0) return 'bg-slate-700 text-slate-200';
        if (this.grandTotal >= 5.5) return 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/40';
        if (this.grandTotal >= 4.0) return 'bg-amber-500/20 text-amber-200 border border-amber-400/40';
        return 'bg-rose-500/20 text-rose-200 border border-rose-400/40';
    }
}" class="space-y-5">

    <div class="space-y-1">
        <h2 class="text-lg font-bold text-[#0B2A59] leading-7">{{ $rubricHeading ?? 'Lembar Penilaian Rubrik' }}</h2>
        <p class="text-xs text-slate-500 leading-5">
            Skala 6 tingkat baku: 1 (Buruk), 2 (Sangat Kurang), 3 (Kurang), 5 (Cukup), 6 (Baik), 7 (Sangat Baik). Nilai berbobot tiap kriteria dihitung otomatis dari Bobot &times; Skor.
        </p>
        @if(!empty($isRubricLocked))
            <div class="mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs leading-4">
                Penilaian ini telah selesai dan menggunakan rekaman rubrik saat penilaian dikirim agar riwayat skor tetap terjaga.
            </div>
        @endif
    </div>

    <div class="space-y-4">
        @foreach($rubric as $idx => $kriteria)
            @php
                $inputName = $kriteria['key'];
                $savedValue = old($inputName, $savedScores[$inputName] ?? null);
            @endphp
            <div class="p-4 border border-slate-200 rounded-2xl bg-slate-50/60 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 border-b border-slate-200/70 pb-3">
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-full bg-[#0B2A59] text-white flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ $idx }}
                        </span>
                        <div class="space-y-1">
                            <h3 class="text-sm font-bold text-slate-900 leading-5">{{ $kriteria['nama'] }}</h3>
                            <p class="text-xs text-slate-600 leading-4">{{ $kriteria['desc'] }}</p>
                        </div>
                    </div>

                    <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pl-10 sm:pl-0 flex-shrink-0">
                        <span class="px-3 py-1 rounded bg-blue-100 text-[#0B2A59] text-xs font-bold leading-4 whitespace-nowrap">
                            Bobot: {{ $kriteria['bobot'] }}%
                        </span>
                        <span class="text-xs font-semibold text-slate-700 leading-4 whitespace-nowrap">
                            Nilai: <strong class="text-[#0B2A59] font-bold" x-text="weightedScore('{{ $inputName }}')">0.00</strong>
                        </span>
                    </div>
                </div>

                <!-- Pilihan Radio Skor Baku (1, 2, 3, 5, 6, 7) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-2">
                    @foreach($scoreScale as $score => $scoreInfo)
                        <label
                            :class="Number(scores['{{ $inputName }}']) === {{ $score }} ? 'border-[#0B2A59] bg-blue-50/80 ring-1 ring-[#0B2A59]' : 'border-slate-200 bg-white hover:border-[#0B2A59]'"
                            class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-colors text-center min-h-[44px]">
                            <input
                                type="radio"
                                name="{{ $inputName }}"
                                value="{{ $score }}"
                                x-model.number="scores['{{ $inputName }}']"
                                {{ (string) $savedValue === (string) $score ? 'checked' : '' }}
                                required
                                class="text-[#0B2A59] focus:ring-[#0B2A59]">
                            <span class="text-xs font-bold text-slate-900 mt-1 leading-4">{{ $scoreInfo['label'] }}</span>
                            <span class="text-[11px] text-slate-500 leading-4">{{ $scoreInfo['desc'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Rekapitulasi Total Skor Akhir Dinamis -->
    <div class="p-5 bg-[#0B2A59] text-white rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div class="space-y-1">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300 leading-4">Kalkulasi Skor Terbobot</span>
            <h3 class="text-base font-bold leading-6">{{ $totalLabel ?? 'Total Nilai Penilaian' }}</h3>
            <p class="text-xs text-slate-200 leading-4">
                Terisi <strong x-text="filledCount">0</strong> dari <strong x-text="totalCriteria">{{ count($rubric) }}</strong> kriteria (skala 1.00 - 7.00).
            </p>
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-4">
            <div class="text-left sm:text-right">
                <span class="block text-xs text-slate-200 leading-4">Kualifikasi</span>
                <span class="text-xs font-bold px-3 py-1 rounded-full inline-block mt-1 leading-4" :class="qualificationClass" x-text="qualificationLabel">
                    Menunggu Penilaian
                </span>
            </div>

            <div class="w-px h-10 bg-white/20 hidden sm:block"></div>

            <div class="text-right">
                <span class="block text-xs text-slate-200 leading-4">Total Nilai</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-300 leading-8">
                    <span x-text="grandTotal.toFixed(2)">0.00</span>
                    <span class="text-sm text-slate-200 font-normal">/ 7.00</span>
                </div>
            </div>
        </div>
    </div>
</div>
