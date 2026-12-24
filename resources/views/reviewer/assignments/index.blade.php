@extends('layouts.dashboard')

@section('title', 'Daftar Penugasan Penilaian')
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

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 leading-4">
                <a href="{{ route('reviewer.dashboard') }}" class="hover:text-[#0B2A59] hover:underline">Beranda Penilai</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Daftar Penugasan</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0B2A59] leading-8 mt-1">Daftar Penugasan Terpadu</h1>
            <p class="text-xs text-slate-500 mt-1 leading-4">
                Kelola seluruh penugasan Proposal, Monev, dan Laporan Akhir untuk Penelitian maupun Pengabdian dalam satu daftar.
            </p>
        </div>

        <a href="{{ route('reviewer.dashboard') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors self-start sm:self-auto">
            Kembali ke Beranda Penilai
        </a>
    </div>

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

    @include('reviewer.partials.assignment-workspace', ['targetRoute' => 'reviewer.assignments.index'])
    @include('reviewer.partials.confirm-modal')
</div>
@endsection
