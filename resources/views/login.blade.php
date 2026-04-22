<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    @vite('resources/css/app.css')
</head>

<body class="flex items-center justify-center h-screen bg-blue-100">

<div class="bg-white p-8 rounded shadow-md w-80">
    <h2 class="text-xl font-bold mb-4 text-center">SmartReviewer</h2>

    <input type="text" placeholder="Email" class="w-full p-2 border mb-3 rounded">
    <input type="password" placeholder="Password" class="w-full p-2 border mb-4 rounded">

    <a href="/dashboard" class="block text-center bg-blue-600 text-white py-2 rounded">
        Login
    </a>
</div>

</body>
</html>