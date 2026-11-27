{{-- Zajednička forma za postavljanje i izmenu oglasa. $product je null kod postavljanja. --}}
@php
    $isEdit = isset($product) && $product;
    $currentCondition = old('condition', $isEdit ? $product->condition : 'Polovno');
    $currentCategory = old('category_id', $isEdit ? $product->category_id : null);
    $existing = $isEdit
        ? array_values(array_filter(array_map('trim', explode(',', (string) $product->images)), function ($i) { return $i !== '' && $i !== 'noimage.jpg'; }))
        : [];
@endphp

<form id="productForm" class="tf-form" method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('products.update', $product->id) : route('products.store') }}" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="tf-alert tf-alert--danger" role="alert">
            <i class='bx bx-error-circle'></i>
            <span>Proveri označena polja. {{ $errors->first() }}</span>
        </div>
    @endif

    <section class="tf-card">
        <div class="tf-card__head"><h2>Osnovno</h2></div>
        <div class="tf-card__body tf-form">
            <div class="tf-field">
                <label class="tf-label" for="productName">Naziv</label>
                <input class="tf-input @error('name') is-invalid @enderror" type="text" name="name" id="productName" required maxlength="255"
                       placeholder="npr. Dečiji bicikl 20 inča, plavi" value="{{ old('name', $isEdit ? $product->name : '') }}">
                @error('name')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            </div>

            <div class="tf-form__row">
                <div class="tf-field">
                    <label class="tf-label" for="condition">Stanje</label>
                    <select class="tf-select" name="condition" id="condition">
                        <option value="Polovno" {{ $currentCondition === 'Polovno' ? 'selected' : '' }}>Polovno</option>
                        <option value="Novo" {{ $currentCondition === 'Novo' ? 'selected' : '' }}>Novo</option>
                    </select>
                </div>
                <div class="tf-field">
                    <label class="tf-label" for="categorySelect">Kategorija</label>
                    <select class="tf-select @error('category_id') is-invalid @enderror" name="category_id" id="categorySelect" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $currentCategory === (string) $category->id ? 'selected' : '' }}
                                    data-electricity="{{ $category->struja }}" data-water="{{ $category->voda }}" data-co2="{{ $category->co2 }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>
            </div>
            <p class="tf-hint" id="impactHint" style="margin:0"></p>
        </div>
    </section>

    <section class="tf-card">
        <div class="tf-card__head">
            <h2>Opis</h2>
            @unless ($isEdit)
                <button type="button" id="generateAiDescription" class="tf-btn tf-btn--line tf-btn--sm" title="Napiše predlog opisa na osnovu naziva i stanja">
                    <i class='bx bx-bulb'></i> <span>Predloži opis</span>
                </button>
            @endunless
        </div>
        <div class="tf-card__body tf-form">
            @unless ($isEdit)
                <p class="tf-hint" style="margin:0">Opiši stanje, veličinu i zašto menjaš stvar. Dugme „Predloži opis“ napiše predlog na osnovu naziva, a ti ga posle doteraš.</p>
            @endunless
            <div class="tf-field">
                <label class="tf-label visually-hidden" for="description">Opis</label>
                <textarea class="tf-textarea" name="description" id="description">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
                @error('description')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="tf-card">
        <div class="tf-card__head"><h2>Slike</h2></div>
        <div class="tf-card__body tf-form">
            @if ($isEdit && count($existing))
                <div class="tf-field">
                    <span class="tf-label">Trenutne slike</span>
                    <div class="tf-previews">
                        @foreach ($existing as $i => $img)
                            <figure><img src="/storage/Product_images/{{ $img }}" alt="">@if ($i === 0)<figcaption>Naslovna</figcaption>@endif</figure>
                        @endforeach
                    </div>
                    <span class="tf-hint">Ako izabereš nove slike, one zamenjuju sve trenutne.</span>
                </div>
            @endif

            <label class="tf-drop" id="tfDrop">
                <input type="file" name="images[]" id="images" multiple accept="image/*">
                <i class='bx bx-image-add' aria-hidden="true"></i>
                <strong>{{ $isEdit ? 'Izaberi nove slike' : 'Dodaj slike' }}</strong>
                <span>Prevuci slike ovde ili klikni. Prva slika je naslovna. JPG, PNG ili WebP.</span>
            </label>
            @error('images')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            @error('images.*')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
            <div class="tf-previews" id="tfPreviews"></div>
        </div>
    </section>

    <div style="display:flex; gap:10px; justify-content:flex-end; flex-wrap:wrap">
        <a href="{{ $isEdit ? route('products.show', $product->id) : '/dashboard' }}" class="tf-btn tf-btn--line">Otkaži</a>
        <button type="submit" class="tf-btn tf-btn--sun" id="productSubmit">
            <i class='bx {{ $isEdit ? 'bx-save' : 'bx-check' }}'></i> {{ $isEdit ? 'Sačuvaj izmene' : 'Objavi oglas' }}
        </button>
    </div>
</form>

<script>
(function () {
    // Pregled izabranih slika
    var input = document.getElementById('images');
    var previews = document.getElementById('tfPreviews');
    var drop = document.getElementById('tfDrop');
    function render() {
        previews.textContent = '';
        Array.prototype.forEach.call(input.files || [], function (file, i) {
            if (!file.type || file.type.indexOf('image/') !== 0) return;
            var fig = document.createElement('figure');
            var img = document.createElement('img');
            img.alt = '';
            img.src = URL.createObjectURL(file);
            img.onload = function () { URL.revokeObjectURL(img.src); };
            fig.appendChild(img);
            if (i === 0) { var c = document.createElement('figcaption'); c.textContent = 'Naslovna'; fig.appendChild(c); }
            previews.appendChild(fig);
        });
    }
    input.addEventListener('change', render);
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });

    // Ušteda po kategoriji
    var cat = document.getElementById('categorySelect');
    var hint = document.getElementById('impactHint');
    function impact() {
        var o = cat.options[cat.selectedIndex];
        if (!o) return;
        var s = parseFloat(o.dataset.electricity) || 0, v = parseFloat(o.dataset.water) || 0, c = parseFloat(o.dataset.co2) || 0;
        hint.textContent = (s || v || c) ? ('Razmenom stvari iz ove kategorije štedi se oko ' + (s || 0) + ' kWh struje, ' + (v || 0) + ' l vode i ' + (c || 0) + ' kg CO₂.') : '';
    }
    cat.addEventListener('change', impact);
    impact();

    // Spreči dupli klik na dugme
    document.getElementById('productForm').addEventListener('submit', function () {
        var b = document.getElementById('productSubmit');
        setTimeout(function () { b.disabled = true; b.textContent = 'Čuvam…'; }, 0);
    });

    // Predlog opisa (AI)
    var gen = document.getElementById('generateAiDescription');
    if (gen) {
        gen.addEventListener('click', function () {
            var name = document.getElementById('productName').value.trim();
            var condition = document.getElementById('condition').value;
            if (!name) {
                if (window.toastr) toastr.warning('Prvo upiši naziv stvari.');
                document.getElementById('productName').focus();
                return;
            }
            var label = gen.querySelector('span');
            gen.disabled = true;
            label.textContent = 'Pišem predlog…';
            fetch('{{ route('products.generate-description') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ product_name: name, condition: condition })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    if (window.editorInstance) window.editorInstance.setData(data.description);
                    else document.getElementById('description').value = data.description;
                    if (window.toastr) toastr.success('Predlog opisa je spreman. Proveri ga i doteraj po potrebi.');
                } else if (window.toastr) {
                    toastr.error(data.message || 'Predlog opisa trenutno nije dostupan.');
                }
            })
            .catch(function () { if (window.toastr) toastr.error('Predlog opisa trenutno nije dostupan. Pokušaj ponovo.'); })
            .then(function () { gen.disabled = false; label.textContent = 'Predloži opis'; });
        });
    }
})();
</script>
