@extends('layouts.admin')

@section('title', 'Kelola Akun Admin')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Daftar semua akun yang memiliki akses ke panel admin.</p>
    <a href="{{ route('admin.users.create') }}"
       class="bg-blue-600 text-white text-sm px-5 py-2.5 rounded-lg hover:bg-blue-700 transition font-medium">
        + Tambah Akun Admin
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
                <th class="text-left px-6 py-3">Nama</th>
                <th class="text-left px-6 py-3">Email</th>
                <th class="text-center px-4 py-3">Role</th>
                <th class="text-left px-6 py-3">Dibuat</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-3 font-medium text-gray-800">
                    {{ $user->name }}
                    @if($user->id === Auth::id())
                        <span class="ml-1 text-xs text-gray-400">(Anda)</span>
                    @endif
                </td>
                <td class="px-6 py-3 text-gray-500">{{ $user->email }}</td>
                <td class="px-4 py-3 text-center">
                    @if($user->role === 'superadmin')
                        <span class="bg-purple-100 text-purple-700 text-xs px-2.5 py-1 rounded-full font-semibold">
                            Super Admin
                        </span>
                    @else
                        <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-semibold">
                            Admin
                        </span>
                    @endif
                </td>
                <td class="px-6 py-3 text-gray-400 text-xs">
                    {{ $user->created_at?->format('d M Y') }}
                </td>
                <td class="px-4 py-3 text-right">
                    @if($user->id !== Auth::id())
                    <div class="flex items-center justify-end gap-3">
                        <button onclick="openResetModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                class="text-amber-600 hover:text-amber-800 text-xs hover:underline">
                            Reset Password
                        </button>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus akun {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-500 hover:text-red-700 text-xs hover:underline">
                                Hapus
                            </button>
                        </form>
                    </div>
                    @else
                        <span class="text-gray-300 text-xs">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modal Reset Password --}}
<div id="resetModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6">
        <h3 class="font-semibold text-gray-800 mb-1">Reset Password</h3>
        <p class="text-sm text-gray-400 mb-5">Akun: <span id="modalUserName" class="font-medium text-gray-700"></span></p>

        <form id="resetForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required minlength="6"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>
            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="button" onclick="closeResetModal()"
                        style="flex:1; padding:10px; border-radius:12px; border:1px solid #e5e7eb;
                               font-size:14px; color:#4b5563; background:#fff; cursor:pointer;">
                    Batal
                </button>
                <button type="submit"
                        style="flex:1; padding:10px; border-radius:12px; border:none;
                               font-size:14px; font-weight:500; color:#fff;
                               background:#2563eb; cursor:pointer;">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetModal(userId, userName) {
    document.getElementById('modalUserName').textContent = userName;
    document.getElementById('resetForm').action = '/admin/users/' + userId + '/password';
    document.getElementById('resetForm').querySelector('[name="password"]').value = '';
    document.getElementById('resetForm').querySelector('[name="password_confirmation"]').value = '';
    document.getElementById('resetModal').classList.remove('hidden');
    document.getElementById('resetModal').classList.add('flex');
}
function closeResetModal() {
    document.getElementById('resetModal').classList.add('hidden');
    document.getElementById('resetModal').classList.remove('flex');
}
// Tutup modal jika klik backdrop
document.getElementById('resetModal').addEventListener('click', function(e) {
    if (e.target === this) closeResetModal();
});
</script>

@endsection
