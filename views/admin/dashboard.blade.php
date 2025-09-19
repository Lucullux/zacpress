@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>WELCOME TO MISSION CONTROL</h1>
<p>Prepare for launch.</p>

<a href="mission-control/users">Users</a>

<span>{{ $content }}</span>
@endsection