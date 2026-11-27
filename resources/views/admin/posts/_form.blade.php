@php $isEdit = isset($post); @endphp
<form method="POST" enctype="multipart/form-data" class="tf-form"
      action="{{ $isEdit ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <section class="tf-card">
        <div class="tf-card__body tf-form">
            <div class="tf-field">
                <label class="tf-label" for="title">Naslov</label>
                <input class="tf-input @error('title') is-invalid @enderror" type="text" id="title" name="title" required maxlength="255" value="{{ old('title', $isEdit ? $post->title : '') }}">
                @error('title')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            </div>

            <div class="tf-field">
                <label class="tf-label" for="content">Tekst</label>
                <textarea class="tf-textarea @error('content') is-invalid @enderror" id="content" name="content" rows="14">{{ old('content', $isEdit ? $post->content : '') }}</textarea>
                @error('content')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            </div>

            <div class="tf-field">
                <label class="tf-label" for="image">Naslovna slika <small>(JPG, PNG ili WebP, do 2 MB)</small></label>
                @if ($isEdit && $post->image && $post->image !== 'noimage.jpg')
                    <img src="{{ asset('storage/Posts_images/' . $post->image) }}" alt="" style="width:220px; aspect-ratio:16/9; object-fit:cover; border-radius:12px; margin-bottom:6px">
                @endif
                <input class="tf-input @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" style="padding:.6rem">
                @error('image')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                @if ($isEdit)<span class="tf-hint">Izaberi novu sliku samo ako želiš da zameniš postojeću.</span>@endif
            </div>
        </div>
    </section>

    <div style="display:flex; gap:10px; justify-content:flex-end">
        <a href="{{ route('admin.posts.index') }}" class="tf-btn tf-btn--line">Otkaži</a>
        <button type="submit" class="tf-btn tf-btn--forest"><i class='bx bx-save'></i> {{ $isEdit ? 'Sačuvaj izmene' : 'Objavi' }}</button>
    </div>
</form>
