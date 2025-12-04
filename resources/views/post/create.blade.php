@extends('layouts.app')

@section('title', 'Home')

@section('content')
<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <input name="author" type="text"> <br><br>
    <input name="title" type="text"> <br><br>
    <input name="content" type="text"> <br><br>
    <button type="submit">Add</button>
</form>

@endsection