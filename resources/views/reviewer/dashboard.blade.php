@extends('layouts.dashboard')

@section('title', 'Beranda Penilai')
@section('portal_name', 'Portal Penilai PKTJ')

@section('content')
<div class="space-y-6"
     @keydown.escape.window="closeConfirmModal()"
     x-data="{
        showConfirmModal: false,
        confirmMode: 'agree',
        commitAgree: false,
        rejectReason: '',
        selectedReview: { kode: '', judul: '', jenis: '', tahap: '', ketua: '', prodi: '', assignedAt: '', deadline: '', agreeUrl: '', rejectUrl: '' },
        openConfirmModal(payload) {
            this.selectedReview = payload;
            this.confirmMode = 'agree';
            this.commitAgree = false;
            this.rejectReason = '';
            this.showConfirmModal = true;
        },
        closeConfirmModal() {
            this.showConfirmModal = false;
        }
     }">

    <!-- Profil Penilai -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#0B2A59] text-white flex items-center justify-center font-bold text-xl flex-shrink-0">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="space-y-1">
                <h1 class="text-2xl font-bold text-[#0B2A59] leading-8">{{ $user->name }}</h1>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 leading-4">
                    <span>NIDN/NIP: <strong class="text-slate-700">{{ $user->nidn_nip ?? '-' }}</strong></span>
                    <span>&bull;</span>
                    <span>Kepakaran: <strong class="text-slate-700">{{ $user->keahlian ?? 'Transportasi Terapan' }}</strong></span>
                </div>
            </div>
        </div>

        <a href="{{ route('reviewer.assignments.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#0B2A59] hover:bg-blue-900 transition-colors self-start md:self-auto">
            Buka Daftar Penugasan
        </a>
    </div>

    <!-- Alert Sesi -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs leading-5 font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 font-medium">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs leading-5 space-y-1">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- 4 Kartu Statistik Penilai -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4">Menunggu Konfirmasi</span>
            <div class="text-3xl font-extrabold text-amber-600 leading-8">{{ $stats['menunggu'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Perlu persetujuan kesediaan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4">Sedang Dinilai</span>
            <div class="text-3xl font-extrabold text-[#0B2A59] leading-8">{{ $stats['sedang_dinilai'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Penugasan aktif berjalan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4">Selesai Dinilai</span>
            <div class="text-3xl font-extrabold text-emerald-700 leading-8">{{ $stats['selesai'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Penilaian telah dikirimkan</div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-1">
            <span class="text-xs font-semibold text-slate-500 leading-4">Mendekati Tenggat</span>
            <div class="text-3xl font-extrabold text-rose-700 leading-8">{{ $stats['mendekati_tenggat'] }}</div>
            <div class="text-xs text-slate-500 leading-4">Batas waktu &le; 3 hari</div>
        </div>
    </div>

    <!-- Pengingat Tenggat Terdekat -->
    @if($upcomingDeadlines->isNotEmpty())
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-3">
            <div class="text-xs font-bold uppercase tracking-wider text-amber-900 leading-4">
                Pengingat Tenggat Penilaian Terdekat
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                @foreach($upcomingDeadlines as $dl)
                    <div class="p-3 rounded-xl bg-white border border-amber-200 space-y-1">
                        <div class="font-bold text-[#0B2A59]">{{ $dl->proposal->kode_usulan }} &bull; {{ $dl->stageLabel() }}</div>
                        <div class="text-slate-800 font-medium line-clamp-1">{{ $dl->proposal->judul }}</div>
                        <div class="text-rose-700 font-bold">
                            Batas: {{ $dl->batas_waktu_review->translatedFormat('d M Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @include('reviewer.partials.assignment-workspace', ['targetRoute' => 'reviewer.dashboard'])
    @include('reviewer.partials.confirm-modal')
</div>
@endsection
