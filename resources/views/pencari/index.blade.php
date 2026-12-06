@extends('layouts.app')
@section('title', 'Data Pencari Kerja')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
<div class="flex flex-wrap justify-between items-center gap-4 mb-6"><div><h1 class="text-2xl font-bold">Data Pencari Kerja</h1><p class="text-sm text-slate-500">Daftar pendaftar yang tersimpan dalam sistem.</p></div><a href="{{ route('petugas.dashboard') }}" class="border rounded-lg px-4 py-2">Kembali ke Dashboard</a></div>
<form class="flex gap-2 mb-5"><input name="q" value="{{ request('q') }}" placeholder="Cari nama, NIK, atau pelatihan" class="border rounded-lg px-4 py-2 flex-1"><button class="bg-slate-800 text-white rounded-lg px-5">Cari</button></form>
<div class="bg-white rounded-2xl border overflow-x-auto"><table class="w-full text-sm text-left"><thead class="bg-slate-100"><tr><th class="p-3">No</th><th class="p-3">Nama</th><th class="p-3">NIK</th><th class="p-3">Pelatihan</th><th class="p-3">Status Kepala Dusun</th><th class="p-3">Aksi</th></tr></thead><tbody class="divide-y">@forelse($pencari as $i=>$item)<tr><td class="p-3">{{ $pencari->firstItem()+$i }}</td><td class="p-3 font-semibold">{{ $item->nama }}</td><td class="p-3">{{ $item->nik }}</td><td class="p-3">{{ $item->bidang_pelatihan }}</td><td class="p-3">{{ $item->status_kepala_dusun }}</td><td class="p-3 whitespace-nowrap"><a class="text-blue-600 font-semibold" href="{{ route('petugas.pencari.show',$item) }}">Detail</a> · <a class="text-amber-600 font-semibold" href="{{ route('petugas.pencari.edit',$item) }}">Edit</a></td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">Belum ada data pendaftar.</td></tr>@endforelse</tbody></table><div class="p-4">{{ $pencari->links() }}</div></div>
</div>
@endsection
