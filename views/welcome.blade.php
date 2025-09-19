@extends('layouts.base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>WELCOME TO ZACPRESS</h1>
<p>this is a welcome page designed to be a placeholder for when the "/" route hasn't been handled yet.</p>

<span>{{ $content }}</span>
@endsection