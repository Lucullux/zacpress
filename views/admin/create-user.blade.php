@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>CREATE A NEW USER</h1>

<form action="/mission-control/user/add" method="post">
    <label for="name">Name</label>
    <input type="text" name="username" id="username">
    <br>
    <label for="email">Email</label>
    <input type="email" name="email" id="email">
    <br>
    <label for="password">Password</label>
    <input type="password" name="password" id="password">
    <br>
    <button type="submit">Create User</button>
</form>

@endsection