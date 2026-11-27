@extends('admin.layouts.app')

@section('title', 'Izmena objave')

@section('content')
<nav class="tf-crumbs"><a href="{{ route('admin.posts.index') }}">Blog</a><i class='bx bx-chevron-right'></i><span>Izmena</span></nav>
<header class="tf-page-head"><div><h1>Izmeni objavu</h1><p>{{ $post->title }}</p></div></header>
<div style="max-width:900px">@include('admin.posts._form', ['post' => $post])</div>
@endsection
