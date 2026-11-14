<template x-if="selectedProposal?.final_report?.identitas">
    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-2 text-xs leading-4">
        <span class="font-bold text-[#0B2A59] block">1. Identitas Laporan Kegiatan:</span>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div>
                <span class="text-slate-500">Jenis Kegiatan:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.jenis_label"></strong>
            </div>
            <div>
                <span class="text-slate-500">Tahun:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.tahun"></strong>
            </div>
            <div>
                <span class="text-slate-500">Bidang Fokus:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.bidang_fokus"></strong>
            </div>
            <div>
                <span class="text-slate-500">Topik Kegiatan:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.topik_kegiatan"></strong>
            </div>
            <div>
                <span class="text-slate-500">Kata Kunci:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.kata_kunci"></strong>
            </div>
            <div>
                <span class="text-slate-500">Lokasi Penelitian:</span>
                <strong class="text-slate-800 ml-1" x-text="selectedProposal.final_report.identitas.lokasi_penelitian"></strong>
            </div>
        </div>
        <div class="pt-1 border-t border-slate-200">
            <span class="text-slate-500 block">Judul Laporan:</span>
            <strong class="text-slate-900 block mt-1 leading-5" x-text="selectedProposal.final_report.identitas.judul"></strong>
        </div>
        <div>
            <span class="text-slate-500 block">Abstrak Laporan:</span>
            <p class="text-slate-700 mt-1 leading-5 line-clamp-3" x-text="selectedProposal.final_report.identitas.abstrak"></p>
        </div>
    </div>
</template>
