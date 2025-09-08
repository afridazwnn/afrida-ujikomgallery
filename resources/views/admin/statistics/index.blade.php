@extends('admin.layout')

@section('title','Statistik Postingan')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Statistik Postingan</h1>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex items-center gap-2">
                <label class="text-sm">Periode:</label>
                <select name="months" class="border rounded px-2 py-1" onchange="this.form.submit()">
                    @foreach([1,3,6] as $m)
                        <option value="{{ $m }}" @selected($months==$m)>{{ $m }} bulan</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.statistics.export.pdf', ['months'=>$months]) }}" class="px-3 py-2 rounded bg-red-600 text-white text-sm">Unduh PDF</a>
        </div>
    </div>

    <div class="bg-white border rounded p-6">
        <h2 class="font-semibold mb-2">Total Postingan per Bulan</h2>
        <ul class="list-disc pl-6 text-gray-700">
            @foreach($labels as $i => $label)
                <li>{{ $label }}: <strong>{{ $data[$i] }}</strong> postingan</li>
            @endforeach
        </ul>
    </div>
@endsection


