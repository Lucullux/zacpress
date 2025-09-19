@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>WELCOME TO POST DIRECTORY</h1>

@foreach ($posts as $post)
<a href="{{ $post['permalink'] }}"><p>{{ $post['title'] }}</p></a>
@endforeach

@endsection