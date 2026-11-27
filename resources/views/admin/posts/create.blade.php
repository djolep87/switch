@extends('admin.layouts.app')

@section('title', 'Nova objava')

@section('content')
<nav class="tf-crumbs"><a href="{{ route('admin.posts.index') }}">Blog</a><i class='bx bx-chevron-right'></i><span>Nova objava</span></nav>
<header class="tf-page-head"><div><h1>Nova objava</h1></div></header>
<div style="max-width:900px">@include('admin.posts._form')</div>
@endsection
