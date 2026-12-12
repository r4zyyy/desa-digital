@props(['status'])
@php
    $warna = match ($status) {
        'draft' => 'bg-slate-100 text-slate-700 ring-slate-300',
        'diajukan' => 'bg-blue-50 text-blue-800 ring-blue-300',
        'perlu_revisi' => 'bg-amber-50 text-amber-800 ring-amber-300',
        'disetujui' => 'bg-emerald-50 text-emerald-800 ring-emerald-300',
        'ditolak' => 'bg-red-50 text-red-800 ring-red-300',
        'menunggu' => 'bg-slate-100 text-slate-700 ring-slate-300',
        'valid' => 'bg-emerald-50 text-emerald-800 ring-emerald-300',
        'tidak_valid' => 'bg-red-50 text-red-800 ring-red-300',
        default => 'bg-slate-100 text-slate-700 ring-slate-300',
    };
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $warna }}">
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>