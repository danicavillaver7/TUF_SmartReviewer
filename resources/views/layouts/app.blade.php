<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartReviewer</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<nav class="bg-blue-600 text-white px-6 py-4 flex justify-between">
    <h1 class="font-bold">SmartReviewer</h1>

    <div class="space-x-4 text-sm">
        <a href="/dashboard">Dashboard</a>
        <a href="/upload">Upload</a>
        <a href="/reviewer">Reviewer</a>
        <a href="/quiz">Quiz</a>
        <a href="/results">Results</a>
        <a href="/" class="bg-white text-blue-600 px-3 py-1 rounded">Logout</a>
    </div>
</nav>

<div class="p-6">
    @yield('content')
</div>

</body>
</html>