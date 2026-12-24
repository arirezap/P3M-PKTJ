@extends($layout)

@section('title', 'Pusat Pemberitahuan')
@section('breadcrumb', 'Pemberitahuan')
@section('portal_name', 'Pusat Pemberitahuan SIM P3M')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0B2A59] leading-7 sm:leading-8">Pusat Pemberitahuan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-5">
                Seluruh pemberitahuan alur usulan, penugasan penilai, keputusan akhir, pengingat batas waktu, dan pembukaan periode hibah.
            </p>
        </div>

        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="min-h-[44px] px-4 py-2 rounded-xl bg-[#0B2A59] hover:bg-blue-900 text-white text-xs font-semibold leading-4">
                    Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </div>

    <!-- Filter Tab -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 shadow-xs inline-flex gap-2 text-xs font-semibold">
        <a href="{{ route('notifications.index', ['filter' => 'semua']) }}"
           class="min-h-[44px] px-4 py-2 rounded-xl inline-flex items-center {{ $filter === 'semua' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            Semua Pemberitahuan
        </a>
        <a href="{{ route('notifications.index', ['filter' => 'belum_dibaca']) }}"
           class="min-h-[44px] px-4 py-2 rounded-xl inline-flex items-center gap-2 {{ $filter === 'belum_dibaca' ? 'bg-[#0B2A59] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            <span>Belum Dibaca</span>
            @if($unreadCount > 0)
                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $filter === 'belum_dibaca' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800' }}">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>
    </div>

    <!-- Daftar Pemberitahuan -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs divide-y divide-slate-100">
        @forelse($notifications as $notif)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $notif->isRead() ? 'bg-white' : 'bg-blue-50/40' }}">
                <div class="space-y-1 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-1 rounded border font-semibold leading-4 {{ $notif->badgeClasses() }}">
                            {{ $notif->typeLabel() }}
                        </span>
                        @if(! $notif->isRead())
                            <span class="px-2 py-1 rounded-full bg-rose-100 text-rose-800 font-bold leading-4">Baru</span>
                        @endif
                        <span class="text-slate-400">{{ $notif->created_at?->translatedFormat('d M Y H:i') }}</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 leading-5">{{ $notif->title }}</h2>
                    <p class="text-slate-600 leading-5 max-w-3xl">{{ $notif->message }}</p>
                </div>

                <div class="flex-shrink-0">
                    <a href="{{ route('notifications.open', $notif) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A59] text-xs font-semibold leading-4 whitespace-nowrap">
                        Buka Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-slate-500 text-sm">
                Belum ada pemberitahuan pada kategori ini.
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
