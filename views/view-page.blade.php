@extends('layouts.base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>{{ $title }}</h1>
<p>{{ $content }}</p>

@endsection