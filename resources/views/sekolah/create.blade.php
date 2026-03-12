@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Sekolah</h2>

    <form method="POST" action="{{ route('sekolah.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Yayasan *</label>
            <select name="yayasan_id" class="w-full px-3 py-2 border rounded @error('yayasan_id') border-red-500 @enderror" required>
                <option value="">Pilih Yayasan</option>
                @foreach($yayasans as $yayasan)
                <option value="{{ $yayasan->id }}" {{ old('yayasan_id') == $yayasan->id ? 'selected' : '' }}>
                    {{ $yayasan->nama_yayasan }}
                </option>
                @endforeach
            </select>
            @error('yayasan_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Sekolah *</label>
            <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" class="w-full px-3 py-2 border rounded @error('nama_sekolah') border-red-500 @enderror" required>
            @error('nama_sekolah')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat *</label>
            <textarea name="alamat" class="w-full px-3 py-2 border rounded @error('alamat') border-red-500 @enderror" required>{{ old('alamat') }}</textarea>
            @error('alamat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon *</label>
            <input type="text" name="no_telp" value="{{ old('no_telp') }}" class="w-full px-3 py-2 border rounded @error('no_telp') border-red-500 @enderror" required>
            @error('no_telp')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('sekolah.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
        </div>
    </form>
</div>
@endsection