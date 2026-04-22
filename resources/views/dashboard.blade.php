@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-[#111827] p-5 rounded-xl">
        <h3 class="font-bold mb-3">Upload Material</h3>
        <div class="border border-dashed border-gray-600 p-6 text-center rounded-lg">
            <p class="text-gray-400">Drag & Drop file</p>
            <button class="mt-3 bg-blue-600 px-4 py-2 rounded">Browse Files</button>
        </div>
    </div>

    <div class="bg-[#111827] p-5 rounded-xl">
        <h3 class="font-bold mb-3">Reviewer</h3>
        <p class="text-gray-400">Study Material: Python_Programming.docx</p>
        <div class="mt-3 bg-[#1f2937] p-3 rounded">
            AI-generated summary will appear here...
        </div>
    </div>

    <div class="bg-[#111827] p-5 rounded-xl">
        <h3 class="font-bold mb-3">Quizzes</h3>

        <div class="bg-[#1f2937] p-3 rounded flex justify-between items-center">
            <span>Python Fundamentals Quiz</span>
            <button class="bg-blue-600 px-3 py-1 rounded">Start</button>
        </div>
    </div>

    <div class="bg-[#111827] p-5 rounded-xl">
        <h3 class="font-bold mb-3">Results</h3>

        <div class="bg-[#1f2937] p-3 rounded">
            <p>Performance History</p>
            <p class="text-green-400 text-xl font-bold mt-2">92%</p>
        </div>
    </div>

</div>

@endsection