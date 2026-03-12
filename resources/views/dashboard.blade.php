@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-xl font-bold mb-2">Total Yayasan</h3>
        <p class="text-3xl text-blue-600">{{ \App\Models\Yayasan::count() }}</p>
        <a href="{{ route('yayasan.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Lihat Detail →</a>
    </div>
    
    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-xl font-bold mb-2">Total Sekolah</h3>
        <p class="text-3xl text-blue-600">{{ \App\Models\Sekolah::count() }}</p>
        <a href="{{ route('sekolah.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Lihat Detail →</a>
    </div>
</div>
@endsection