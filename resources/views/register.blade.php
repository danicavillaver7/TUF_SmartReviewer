<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white w-80 p-8 rounded-xl shadow-md">

    <h2 class="text-2xl font-bold text-center mb-6">
        Create Account
    </h2>

    <input type="text"
           placeholder="Name"
           class="w-full p-2 border rounded mb-3">

    <input type="text"
           placeholder="Email"
           class="w-full p-2 border rounded mb-3">

    <input type="password"
           placeholder="Password"
           class="w-full p-2 border rounded mb-4">

    <a href="/dashboard"
       class="block text-center bg-blue-600 text-white py-2 rounded">
        Register
    </a>

    <p class="text-sm text-center mt-4 text-gray-500">
        Already have an account?
        <a href="/login" class="text-blue-600">Login</a>
    </p>

</div>

</body>
</html>