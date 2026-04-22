@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<div class="grid md:grid-cols-3 gap-4">

    <div class="bg-[#111827] p-4 rounded-xl">
        <h3 class="font-bold">Materials</h3>
        <p class="text-gray-400">5 uploaded</p>
    </div>

    <div class="bg-[#111827] p-4 rounded-xl">
        <h3 class="font-bold">Average Score</h3>
        <p class="text-gray-400">85%</p>
    </div>

    <div class="bg-[#111827] p-4 rounded-xl">
        <h3 class="font-bold">Progress</h3>
        <p class="text-gray-400">Improving</p>
    </div>

</div>

@endsection