@extends('admin.layouts.app')

@section('title', 'Blog')

@section('content')
<header class="tf-page-head">
    <div>
        <h1>Blog</h1>
        <p>Ukupno objava: {{ $postsCount }}</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="tf-btn tf-btn--sun"><i class='bx bx-plus'></i> Nova objava</a>
</header>

<section class="tf-card">
    <div class="tf-table-wrap">
        <table class="tf-table">
            <thead><tr><th></th><th>Naslov</th><th>Objavljeno</th><th></th></tr></thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>@if ($post->image && $post->image !== 'noimage.jpg')<img src="{{ asset('storage/Posts_images/' . $post->image) }}" alt="">@else<span class="tf-row__img" style="width:44px;height:44px;font-size:1.1rem"><i class='bx bx-news'></i></span>@endif</td>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            <br><span class="tf-hint">{{ \App\Support\Html::excerpt($post->content, 80) }}</span>
                        </td>
                        <td>{{ optional($post->created_at)->format('d.m.Y.') }}</td>
                        <td>
                            <div style="display:flex; gap:4px; justify-content:flex-end">
                                <a class="tf-icon-btn" href="{{ route('blog.show', $post->id) }}" target="_blank" title="Pogledaj na sajtu" aria-label="Pogledaj na sajtu"><i class='bx bx-link-external'></i></a>
                                <a class="tf-icon-btn" href="{{ route('admin.posts.edit', $post->id) }}" title="Izmeni" aria-label="Izmeni objavu"><i class='bx bx-edit-alt'></i></a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" data-tf-confirm="Objava „{{ $post->title }}“ će biti trajno obrisana." data-tf-confirm-title="Obrisati objavu?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tf-icon-btn tf-icon-btn--danger" title="Obriši" aria-label="Obriši objavu"><i class='bx bx-trash'></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="tf-hint" style="padding:32px; text-align:center">Još nema objava. <a class="tf-link" href="{{ route('admin.posts.create') }}">Napiši prvu</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
