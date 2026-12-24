<div x-show="activeTab === 'monev'"
     x-cloak
     id="panel-monev"
     role="tabpanel"
     aria-labelledby="tab-monev"
     class="space-y-6">

    @if(! $isPostProposalUnlocked)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div class="space-y-2">
                    <h2 class="text-base font-bold text-slate-900 leading-6">Fase 2. Monev Belum Terbuka</h2>
                    <p class="text-xs text-slate-600 leading-5 max-w-2xl">
                        Pengisian instrumen Pemantauan dan Evaluasi (Monev) serta pemantauan nilai penilai akan terbuka secara otomatis setelah proposal Anda dinyatakan <strong>Diterima &amp; Didanai</strong> oleh P3M PKTJ.
                    </p>
                    <button type="button" @click="selectTab('proposal')"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-[#0B2A59] bg-blue-50 hover:bg-blue-100 transition-colors leading-4">
                        Kembali ke Tab 1. Proposal
                    </button>
                </div>
            </div>
        </div>
    @elseif(! $monevSubmitted)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Instrumen Pemantauan dan Evaluasi (Monev)</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">
                        {{ $monev ? 'Draf isian Monev tersimpan. Lengkapi seluruh butir dan kirimkan untuk dinilai penilai PKTJ.' : 'Pelaporan kemajuan mencakup 7 indikator capaian kinerja, 7 aspek evaluasi pelaksanaan, dan bukti luaran antara.' }}
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200 self-start sm:self-auto">
                    {{ $monev ? 'Draf Monev Tersimpan' : 'Belum Diisi' }}
                </span>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-slate-700 leading-5 space-y-1">
                    <div class="font-bold text-slate-900">Langkah Pengisian Monev</div>
                    <p>Setelah dikirimkan, progres Monev Anda akan berurutan: 1. Terkirim, 2. Proses Penilaian, dan 3. Selesai.</p>
                </div>
                <a href="{{ route('dosen.proposals.monev.create', $proposal) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4 whitespace-nowrap">
                    {{ $monev ? 'Lanjutkan Draf Monev' : 'Isi Instrumen Monev' }}
                </a>
            </div>
        </div>
    @else
        <!-- Tracker 3 Tahap Monev (1..3) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 leading-5">Tahapan Progres Monev</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">
                        Dikirim pada: {{ $monev->tanggal_monev ? $monev->tanggal_monev->translatedFormat('d F Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold leading-4 border {{ $monevStage === 3 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($monev->status_monev === 'revisi' ? 'bg-rose-50 text-rose-800 border-rose-200' : ($monevStage === 2 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-blue-50 text-[#0B2A59] border-blue-200')) }}">
                    @if($monev->status_monev === 'menunggu_keputusan')
                        Menunggu Keputusan Admin
                    @elseif($monev->status_monev === 'revisi')
                        Perlu Revisi Monev
                    @else
                        {{ \App\Http\Controllers\Dosen\MonevProgressController::stageLabel($monev->status_monev) }}
                    @endif
                </span>
            </div>

            @if($monev->status_monev === 'revisi')
                <div class="p-4 sm:p-5 rounded-xl bg-amber-50 border border-amber-300 space-y-3 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <strong class="text-sm font-bold text-amber-950 leading-5">Permintaan Perbaikan Monev dari Admin P3M</strong>
                        @if($monev->batas_waktu_revisi)
                            <span class="px-3 py-1 rounded-lg bg-white border border-amber-300 text-amber-900 font-bold">
                                Batas Waktu: {{ $monev->batas_waktu_revisi->translatedFormat('d F Y') }}
                            </span>
                        @endif
                    </div>
                    @if($monev->catatan_reviewer)
                        <p class="text-slate-700 leading-5 bg-white p-3 rounded-lg border border-amber-200">{{ $monev->catatan_reviewer }}</p>
                    @endif
                    <div>
                        <a href="{{ route('dosen.proposals.monev.create', $proposal) }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors leading-4">
                            Perbaiki &amp; Kirim Ulang Monev
                        </a>
                    </div>
                </div>
            @endif

            @php
                $monevSteps = [
                    1 => ['title' => '1. Terkirim', 'desc' => 'Laporan Monev telah diserahkan ke P3M PKTJ.'],
                    2 => ['title' => '2. Proses Penilaian', 'desc' => 'Penilai PKTJ sedang menilai capaian dan pelaksanaan kegiatan.'],
                    3 => ['title' => '3. Selesai', 'desc' => 'Evaluasi penilai selesai; nilai dan catatan hasil Monev terbuka.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($monevSteps as $stepNum => $stepInfo)
                    @php
                        $isPassed = $stepNum < $monevStage;
                        $isCurrent = $stepNum === $monevStage;
                    @endphp
                    <div class="p-4 rounded-xl border transition-colors {{ $isCurrent ? 'border-[#0B2A59] bg-blue-50/40 ring-1 ring-[#0B2A59]' : ($isPassed ? 'border-emerald-200 bg-emerald-50/40' : 'border-slate-200 bg-slate-50') }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $isCurrent ? 'bg-[#0B2A59] text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700') }}">
                                @if($isPassed || ($stepNum === 3 && $isCurrent))
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    {{ $stepNum }}
                                @endif
                            </div>
                            <div class="text-sm font-bold leading-5 {{ $isCurrent ? 'text-[#0B2A59]' : ($isPassed ? 'text-emerald-900' : 'text-slate-600') }}">
                                {{ $stepInfo['title'] }}
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 leading-5 mt-3">{{ $stepInfo['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Nilai & Catatan Penilai Monev (Terkunci sebelum tahap 3. Selesai) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0B2A59] leading-6">Nilai Hasil Monev &amp; Catatan Penilai</h2>
                @if($monevReviews->isNotEmpty())
                    <div class="text-xs text-slate-600 leading-4">
                        Penilai PKTJ: <strong class="text-slate-900">{{ $monevReviews->pluck('reviewer.name')->filter()->implode(', ') }}</strong>
                    </div>
                @endif
            </div>

            @if($monevCompleted)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 space-y-1">
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800 leading-4">Nilai Hasil Monev</div>
                        <div class="text-3xl font-bold text-[#0B2A59] leading-10">
                            {{ $visibleMonevScore !== null ? number_format((float) $visibleMonevScore, 2) : '-' }}
                            <span class="text-sm font-medium text-slate-600">/ 7.00</span>
                        </div>
                        <div class="text-xs text-emerald-900 leading-4">Status Penilaian: <strong>Selesai</strong></div>
                    </div>

                    <div class="lg:col-span-2 p-5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-700 leading-4">Catatan Evaluasi Penilai</div>
                        @if($visibleMonevNotes)
                            <p class="text-xs sm:text-sm text-slate-800 leading-6 whitespace-pre-line">{{ $visibleMonevNotes }}</p>
                        @else
                            <p class="text-xs text-slate-500 italic leading-5">Penilai tidak menyertakan catatan tambahan.</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="p-5 rounded-xl bg-slate-50 border border-dashed border-slate-300 space-y-2">
                    <div class="text-sm font-bold text-slate-800 leading-5">
                        {{ $monevStage === 1 ? 'Laporan Monev Telah Terkirim ke P3M' : 'Laporan Monev Sedang Dalam Proses Penilaian' }}
                    </div>
                    <p class="text-xs text-slate-600 leading-5">
                        Nilai hasil Monev dan catatan evaluasi penilai masih terkunci dan akan muncul otomatis setelah penilai menyelesaikan penilaian (tahap 3. Selesai).
                    </p>
                </div>
            @endif
        </div>

        <!-- Ringkasan 14 Butir Instrumen Monev Terkirim -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B2A59] leading-6">Ringkasan Laporan Monev Terkirim</h2>
                    <p class="text-xs text-slate-500 leading-4 mt-1">Arsip 7 indikator capaian, 7 uraian pelaksanaan, dan bukti luaran antara.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if($monev->file_bukti_luaran)
                        <a href="{{ asset('storage/' . $monev->file_bukti_luaran) }}" target="_blank"
                           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0B2A59] border border-blue-200 text-xs font-semibold leading-4 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Unduh Bukti Luaran</span>
                        </a>
                    @endif
                    <a href="{{ route('dosen.proposals.monev.show', $proposal) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold leading-4 transition-colors">
                        Lihat Rekapitulasi Monev
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">1. Capaian Penelitian / Kegiatan</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ $monev->capaian_penelitian ?? '-' }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">2. Publikasi Ilmiah</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->publikasi_ilmiah)) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">3. Pemakalah Pertemuan Ilmiah</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->pemakalah_ilmiah)) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">4. Hak Kekayaan Intelektual</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->hki)) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">5. Teknologi Tepat Guna</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->teknologi_tepat_guna)) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">6. Produk / Purwarupa / Rekayasa</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->produk_purwarupa)) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-slate-500 leading-4">7. Buku Ajar / Bahan Ajar</div>
                    <div class="font-bold text-slate-900 leading-5 mt-1">{{ str_replace('_', ' ', ucfirst((string) $monev->buku_ajar)) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                @php
                    $monevEssays = [
                        'Uraian Kegiatan yang Telah Dilaksanakan' => $monev->kegiatan_terlaksana,
                        'Kesesuaian Waktu Pelaksanaan' => $monev->kesesuaian_waktu,
                        'Kesesuaian Metode Pelaksanaan' => $monev->kesesuaian_metode,
                        'Kesesuaian Peran Personalia Tim' => $monev->kesesuaian_personalia,
                        'Kesesuaian Realisasi Anggaran' => $monev->kesesuaian_anggaran,
                        'Kesesuaian Sarana dan Prasarana' => $monev->kesesuaian_sarpras,
                        'Kesesuaian Target Luaran' => $monev->kesesuaian_target,
                    ];
                @endphp
                @foreach($monevEssays as $essayLabel => $essayValue)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <div class="font-bold text-slate-700 leading-4">{{ $essayLabel }}</div>
                        <p class="text-slate-700 leading-5 whitespace-pre-line">{{ $essayValue ?: '-' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
