@extends('layouts.admin')

@section('title', 'Ganti Password')

@section('content')

<div class="max-w-md">

    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8">
        <p class="text-sm text-gray-500 mb-6">
            Mengubah password untuk akun <strong class="text-gray-700">{{ Auth::user()->email }}</strong>
        </p>

        <form method="POST" action="{{ route('admin.profile.update-password') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                <input type="password" name="password_lama" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="password" required minlength="6"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="pt-1">
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium text-sm
                               hover:bg-blue-700 transition">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
