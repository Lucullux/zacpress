@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>WELCOME TO USER DIRECTORY</h1>

@foreach ($users as $user)
    <p>{{ $user['username'] }}</p>
@endforeach

@endsection