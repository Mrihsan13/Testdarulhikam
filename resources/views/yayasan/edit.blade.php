@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Edit Yayasan</h2>

    <form method="POST" action="{{ route('yayasan.update', $yayasan) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Yayasan *</label>
            <input type="text" name="nama_yayasan" value="{{ old('nama_yayasan', $yayasan->nama_yayasan) }}" class="w-full px-3 py-2 border rounded @error('nama_yayasan') border-red-500 @enderror" required>
            @error('nama_yayasan')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat *</label>
            <textarea name="alamat" class="w-full px-3 py-2 border rounded @error('alamat') border-red-500 @enderror" required>{{ old('alamat', $yayasan->alamat) }}</textarea>
            @error('alamat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon *</label>
            <input type="text" name="no_telp" value="{{ old('no_telp', $yayasan->no_telp) }}" class="w-full px-3 py-2 border rounded @error('no_telp') border-red-500 @enderror" required>
            @error('no_telp')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('yayasan.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
        </div>
    </form>
</div>
@endsection