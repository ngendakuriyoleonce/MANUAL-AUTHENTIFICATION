@extends("base")
@section('title',"DASHBOARD")

    <p class=" text-green-500 p-3 font-bold rounded-lg ">WELCOME, {{Auth::User()->name}}</p>

<form action="{{Route('logout')}}" method="post">
@csrf
 <button type="submit" class="py-2 px-4 bg-red-500 hover:bg-red-700 text-white rounded-md">Logout</button>
</form>