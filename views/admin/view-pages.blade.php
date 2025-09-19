@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>WELCOME TO PAGE DIRECTORY</h1>

@foreach ($pages as $page)
    <a href="{{$page['permalink']}}">{{ $page['title'] }}</a>
@endforeach

@endsection