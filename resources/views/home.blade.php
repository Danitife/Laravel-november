@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1>Welcome to my home page !!!</h1>

@if($age >= 18)
<h2>I am an adult</h2>
@elseif($age < 18 && $age> 0)
    <h1>I'm not yet of age</h1>
    @else
    <h1>Invalid age</h1>
    @endif

    @foreach($hobbies as $hobbie)
    <h1>{{$hobbie}}</h1>
    @endforeach

    @endsection