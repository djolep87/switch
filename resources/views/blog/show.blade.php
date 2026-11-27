@extends('layouts.master')

@section('title', $post->title . ' — Trange Frange blog')
@section('meta_description', \App\Support\Html::excerpt($post->content, 155))

@section('content')
<div class="tf-page">
    <article class="tf-wrap tf-wrap--text">
        <nav class="tf-crumbs" aria-label="Putanja"><a href="{{ route('blog.index') }}">Blog</a><i class='bx bx-chevron-right' aria-hidden="true"></i><span>{{ \Illuminate\Support\Str::limit($post->title, 50) }}</span></nav>
        <header style="margin-bottom:28px">
            <h1 style="font-size:clamp(2rem, 4.2vw, 3rem); font-weight:800; line-height:1.08; letter-spacing:-.025em">{{ $post->title }}</h1>
            <p class="tf-hint" style="margin:12px 0 0"><time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('d.m.Y.') }}</time></p>
        </header>

        @if ($post->image && $post->image !== 'noimage.jpg')
            <figure class="tf-article__cover"><img src="{{ asset('storage/Posts_images/' . $post->image) }}" alt=""></figure>
        @endif

        <div class="tf-prose">{!! $post->content !!}</div>

        <footer style="margin-top:48px; padding-top:24px; border-top:1px solid var(--tf-line); display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap">
            <a href="{{ route('blog.index') }}" class="tf-btn tf-btn--line"><i class='bx bx-left-arrow-alt'></i> Sve objave</a>
            <a href="/" class="tf-btn tf-btn--forest">Pogledaj oglase</a>
        </footer>
    </article>
</div>
@endsection
