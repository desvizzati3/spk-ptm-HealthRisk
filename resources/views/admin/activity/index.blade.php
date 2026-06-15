@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')

<div class="mb-4">
    <p class="text-sm text-gray-500">Riwayat perubahan yang dilakukan oleh admin.</p>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

    @if($logs->isEmpty())
        <p class="text-center text-gray-400 text-sm py-12">Belum ada aktivitas tercatat.</p>
    @else
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="text-left px-6 py-3">Tanggal & Jam</th>
                    <th class="text-left px-6 py-3">Admin</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                    <th class="text-left px-4 py-3">Detail Perubahan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($logs as $log)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 text-gray-400 text-xs whitespace-nowrap">
                        {{ $log->created_at?->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-3">
                        <p class="font-medium text-gray-800">{{ $log->user?->name ?? '—' }}</p>
                        <p class="text-xs text-gray-400">{{ $log->user?->email ?? '' }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $log->user?->role === 'superadmin' ? 'Super Admin' : 'Admin' }}
                        </p>
                    </td>
                    <td class="px-4 py-3">
                        <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">
                        {{ $log->detail ?: '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    @endif
</div>

@endsection
