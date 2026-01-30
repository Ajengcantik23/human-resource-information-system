@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard</h1>

<div class="grid grid-cols-3 gap-4">
    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-600">Total Pegawai</h2>
        <p class="text-3xl font-bold text-blue-700">0</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-600">Naik Gaji Tahun Ini</h2>
        <p class="text-3xl font-bold text-green-600">0</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-600">Siap Naik Gaji</h2>
        <p class="text-3xl font-bold text-orange-500">0</p>
    </div>
</div>
@endsection
