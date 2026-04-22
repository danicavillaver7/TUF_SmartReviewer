<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartReviewer</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#080818] text-[#e8e8f0] min-h-screen">

<nav class="flex justify-between items-center px-6 h-[60px] bg-[#0f0f2a] border-b border-[#2a2a5a]">

    <h1 class="font-bold">SmartReviewer</h1>

    <div class="flex gap-4 text-sm">

        <a href="/dashboard" class="text-[#7b7b9e] hover:text-white">Dashboard</a>
        <a href="/upload" class="text-[#7b7b9e] hover:text-white">Upload</a>
        <a href="/reviewer" class="text-[#7b7b9e] hover:text-white">Reviewer</a>
        <a href="/quiz" class="text-[#7b7b9e] hover:text-white">Quiz</a>
        <a href="/results" class="text-[#7b7b9e] hover:text-white">Results</a>

        <a href="/"
           class="text-red-300 border border-red-400/30 px-3 py-1 rounded hover:bg-red-500/20">
            Logout
        </a>

    </div>
</nav>

<div class="p-6">
    @yield('content')
</div>

</body>
</html>