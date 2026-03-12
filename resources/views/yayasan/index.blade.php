@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Data Yayasan</h2>
        <a href="{{ route('yayasan.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Tambah Yayasan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">No</th>
                    <th class="border p-2">Nama Yayasan</th>
                    <th class="border p-2">Alamat</th>
                    <th class="border p-2">No. Telepon</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($yayasans as $index => $yayasan)
                <tr>
                    <td class="border p-2 text-center">{{ $index + 1 }}</td>
                    <td class="border p-2">{{ $yayasan->nama_yayasan }}</td>
                    <td class="border p-2">{{ $yayasan->alamat }}</td>
                    <td class="border p-2">{{ $yayasan->no_telp }}</td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('yayasan.edit', $yayasan) }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 mr-1 inline-block">Edit</a>
                        <form method="POST" action="{{ route('yayasan.destroy', $yayasan) }}" class="inline" onsubmit="return confirm('Yakin hapus data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection