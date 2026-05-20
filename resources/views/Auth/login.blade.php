@extends("base")
@section('title',"LOGIN PAGE")
@section('content')
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
    
    <!-- Title -->
    <h2 class="text-2xl font-bold text-gray-800 text-center">Welcome Back</h2>
    <p class="text-gray-500 text-center mt-2">Login to your account</p>

    <!-- Form -->
    <form class="mt-6 space-y-4" action="{{route('storeLogin')}}" method="POST">
      @csrf
      <!-- Email -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Email or Username</label>
        <input type="text" placeholder="Enter your email" name="login"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
     @error('login')
      <p class="bg-red-100 text-red-500 p-3 font-bold rounded-lg ">{{$message}}</p>
    @enderror
        </div>

      <!-- Password -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Password</label>
        <input type="password" placeholder="Enter your password" name="password"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
     @error('password')
      <p class="bg-red-100 text-red-500 p-3 font-bold rounded-lg ">{{$message}}</p>
    @enderror
        </div>

      <!-- Login Button -->
      <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
        Login
      </button>
    </form>

    <!-- Register Link -->
    <p class="text-center text-gray-600 text-sm mt-6">
      Don't have an account?
      <a href="{{route('RegisterForm')}}" class="text-green-600 font-semibold hover:underline">
        Register
      </a>
    </p>

  </div>

@endsection