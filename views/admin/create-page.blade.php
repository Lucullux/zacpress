@extends('layouts.admin-base')

@section('title')
    {{ $title ?? null }}
@endsection

@section('content')
<h1>CREATE A NEW PAGE</h1>

<form action="/mission-control/page/add" method="post">
    
    <label for="title">Title</label>
    <input type="text" name="title" id="title">
    <br>
    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug">
    <br>
    <label for="content">Content</label>
    <textarea name="content" id="content" cols="30" rows="10"></textarea>
    <br>
    <button type="submit">Create Page</button>
    
</form>

@endsection