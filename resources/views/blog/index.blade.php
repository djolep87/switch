@extends('layouts.master')

@section('title', 'Blog — Trange Frange')

@section('content')
<section class="tf-band">
    <div class="tf-wrap">
        <h1>Blog</h1>
        <p>Saveti za razmenu, priče iz zajednice i ideje za život sa manje otpada.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap">
        @if ($posts->count())
            <div class="tf-posts">
                @foreach ($posts as $post)
                    <a class="tf-post" href="{{ route('blog.show', $post->id) }}">
                        <div class="tf-post__img">
                            @if ($post->image && $post->image !== 'noimage.jpg')
                                <img src="{{ asset('storage/Posts_images/' . $post->image) }}" alt="" loading="lazy">
                            @else
                                <span class="tf-post__noimg"><i class='bx bx-news'></i></span>
                            @endif
                        </div>
                        <div class="tf-post__body">
                            <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('d.m.Y.') }}</time>
                            <h2>{{ $post->title }}</h2>
                            <p>{{ \App\Support\Html::excerpt($post->content, 140) }}</p>
                            <span class="tf-post__more">Pročitaj <i class='bx bx-right-arrow-alt' aria-hidden="true"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="tf-pagination">{{ $posts->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
            @endif
        @else
            <div class="tf-empty">
                <i class='bx bx-news'></i>
                <h3>Još nema objava</h3>
                <p>Uskoro ovde stižu saveti i priče iz zajednice.</p>
            </div>
        @endif
    </div>
</div>
@endsection
