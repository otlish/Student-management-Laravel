<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Create Account</h2>

    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error )
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('register.store') }}" method="post">
      @csrf
      
      <!-- Name -->
      <div class="mb-4">
        <label class="block text-gray-600 font-medium mb-1">Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name"
          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:outline-none" required autofocus>
      </div>

      <!-- Email -->
      <div class="mb-4">
        <label class="block text-gray-600 font-medium mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:outline-none" required>
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="block text-gray-600 font-medium mb-1">Password</label>
        <input type="password" name="password" placeholder="Create a password"
          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:outline-none" required autocomplete="new-password">
      </div>

      <!-- Confirm Password -->
      <div class="mb-6">
        <label class="block text-gray-600 font-medium mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm your password"
          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:outline-none" required autocomplete="new-password">
      </div>

      <!-- Submit Button -->
      <button type="submit"
        class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition font-bold shadow-md hover:shadow-lg">
        Sign Up
      </button>
    </form>

    <!-- Footer Links -->
    <p class="text-center text-gray-600 text-sm mt-6">
      Already have an account?
      <a href="{{ route('login') }}" class="text-red-600 hover:underline font-semibold">
        Login
      </a>
    </p>
  </div>

</body>
</html>