@extends("base")
@section('title',"REGISTER PAGE")
@section('content')
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md mx-7">
    
    <!-- Title -->
    <h2 class="text-2xl font-bold text-gray-800 text-center">CREATE ACOUNT</h2>
   
@if (session('success'))
    <p class="bg-green-500 text-white p-3 font-bold">{{session('success')}}</p>

@endif
    <!-- Form -->
    <form action="{{route('Storeuser')}}"  method="POST" class="mt-6 space-y-4" >
@csrf
      <!-- name -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Full name</label>
        <input type="text" placeholder="Enter your name" name="name"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
    @error('name')
      <p class="bg-red-100 text-red-500 p-3 font-bold rounded-lg ">{{$message}}</p>
    @enderror
        </div>
          <!-- username -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Username</label>
        <input type="text" placeholder="Enter your name" name="username"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
    @error('username')
      <p class="bg-red-100 text-red-500 p-3 font-bold rounded-lg ">{{$message}}</p>
    @enderror
        </div>

      <!-- Email -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Email</label>
        <input type="email" placeholder="Enter your email" name="email"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
    @error('email')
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

 <!-- Password_confrimation -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Confirm Password</label>
        <input type="password" placeholder="Enter your password " name="password_confirmation"
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
      @error('password_confirmation')
      <p class="bg-red-100 text-red-500 p-3 font-bold rounded-lg ">{{$message}}</p>
    @enderror
        </div>

      <!-- Register Button -->
      <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
        Register
      </button>

    </form>

    <!-- Register Link -->
    <p class="text-center text-gray-600 text-sm mt-6">
      Already have an account?
      <a href="{{route('login')}}" class="text-green-600 font-semibold hover:underline">
        Login
      </a>
    </p>

  </div>

@endsection