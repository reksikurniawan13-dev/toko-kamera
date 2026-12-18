<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-6 rounded shadow-md w-80">
        <h2 class="text-2xl font-bold mb-1 text-center">Login {{ config('app.name') }}</h2>
        <p class="text-sm text-gray-500 mb-4 text-center">Admin toko jual beli kamera</p>

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <label for="email" class="text-sm">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full border p-2 mb-3 rounded" required>

            <label for="password" class="text-sm">Password</label>
            <input type="password" id="password" name="password" class="w-full border p-2 mb-3 rounded" required>

            <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded">Login</button>
        </form>

        @error('login_error')
            <p class="text-red-500 text-sm mt-3 text-center" role="alert">{{ $message }}</p>
        @enderror
        @error('email')
            <p class="text-red-500 text-sm mt-3 text-center" role="alert">{{ $message }}</p>
        @enderror
    </div>
</body>
</html>
