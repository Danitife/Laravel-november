@extends('../layouts.app')

@section('title', 'Home')

@section('content')
<h1>Welcome to the page that displays all the posts !!!</h1>

@if(count($post) < 1)
    <h2>There are no post currently</h2>
    <a href="/posts/create">Create post</a>
    @else
    <h2>Here are all the posts</h2>
    @foreach($post as $pst)
    <div style="border: 1px solid lightgray; margin: 10px">
        <h3>{{$pst->author}}</h3>
        <h3>{{$pst->title}}</h3>
        <h3>{{$pst->content}}</h3>
    </div>
    @endforeach
    @endif
    <!-- @if(count($post) < 1)
    <h2>There are no post currently</h2>
    @else
    <h2>Here are all the posts</h2>
    @foreach($post as $pst)
    <div>
        <h3>{{$pst}}</h3>
    </div>
    @endforeach
    @endif -->
    @endsection