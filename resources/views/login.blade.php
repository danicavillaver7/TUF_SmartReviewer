<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SmartReviewer</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white w-80 p-8 rounded-xl shadow-md">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">
        SmartReviewer
    </h2>

    <input type="text"
           placeholder="Email"
           class="w-full p-2 border rounded mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

    <input type="password"
           placeholder="Password"
           class="w-full p-2 border rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500">

    <a href="/dashboard"
       class="block text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
        Login
    </a>

    <p class="text-sm text-center mt-4 text-gray-500">
        No account?
        <a href="/register" class="text-blue-600 hover:underline">Register</a>
    </p>

</div>

</body>
</html>