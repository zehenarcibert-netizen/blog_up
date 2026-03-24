@extends('layouts.app')
@section('titre', 'Nouvel article')

@section('contenu')
{{-- Arrière-plan news-default.png --}}
<div class="create-bg" style="background-image: url('{{ asset('images/news-default.png') }}');">
<div class="create-bg-overlay"></div>
</div>

<div class="container form-page" style="position:relative;z-index:2;">
    <div class="form-card">

        {{-- ══ EN-TÊTE avec logo UP ══ --}}
        <div class="form-card-header-logo">
            <div class="form-header-img">
                <img src="{{ asset('images/logo.png') }}" alt="Université de Parakou" class="form-logo">
            </div>
            <div class="form-header-info">
                <h1>✦ Nouvel article</h1>
                <p>Université de Parakou — Blog Universitaire</p>
            </div>
            <a href="{{ route('articles.mes-articles') }}" class="btn-sm-outline">← Mes articles</a>
        </div>

        <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="titre">Titre <span class="req">*</span></label>
                <input type="text" id="titre" name="titre"
                       value="{{ old('titre') }}" placeholder="Titre de votre article…" required
                       class="{{ $errors->has('titre') ? 'input-err' : '' }}">
                @error('titre')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="contenu">Contenu <span class="req">*</span></label>
                <textarea id="contenu" name="contenu" rows="12"
                          placeholder="Rédigez votre article ici…" required
                          class="{{ $errors->has('contenu') ? 'input-err' : '' }}">{{ old('contenu') }}</textarea>
                @error('contenu')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="categorie_id">Catégorie <span class="req">*</span></label>
                    <select id="categorie_id" name="categorie_id" required
                            class="{{ $errors->has('categorie_id') ? 'input-err' : '' }}">
                        <option value="">— Choisir —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="statut">Statut <span class="req">*</span></label>
                    <select id="statut" name="statut" required>
                        <option value="brouillon" {{ old('statut','brouillon')==='brouillon'?'selected':'' }}>✏️ Brouillon</option>
                        <option value="publie" {{ old('statut')==='publie'?'selected':'' }}>✅ Publié</option>
                    </select>
                </div>
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label>🖼️ Image <small>(JPG, PNG — max 4 Mo)</small></label>
                <div class="upload-zone" id="zone-img">
                    <input type="file" id="input-img" name="image"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="previewImg(this)">
                    <label for="input-img" class="upload-label">
                        <span style="font-size:2rem;">🖼️</span>
                        <span>Cliquer pour choisir une image</span>
                        <small>JPG, PNG ou WebP · max 4 Mo</small>
                    </label>
                    <img id="prev-img" src="" alt="" style="display:none;max-height:200px;border-radius:8px;margin-top:10px;width:100%;object-fit:cover;">
                </div>
                @error('image')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Vidéo --}}
            <div class="form-group">
                <label>🎬 Vidéo <small>(MP4 — max 50 Mo)</small></label>
                <div class="upload-zone" id="zone-vid">
                    <input type="file" id="input-vid" name="video"
                           accept="video/mp4,video/quicktime,video/webm"
                           onchange="previewVid(this)">
                    <label for="input-vid" class="upload-label">
                        <span style="font-size:2rem;">🎬</span>
                        <span>Cliquer pour choisir une vidéo</span>
                    </label>
                    <video id="prev-vid" controls style="display:none;width:100%;border-radius:8px;margin-top:10px;"></video>
                </div>
                @error('video')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('articles.mes-articles') }}" class="btn-sm-outline">Annuler</a>
                <button type="submit" onclick="document.getElementById('statut').value='brouillon'" class="btn-outline-green">
                    💾 Brouillon
                </button>
                <button type="submit" onclick="document.getElementById('statut').value='publie'" class="btn-primary">
                    🚀 Publier
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImg(input) {
    if (!input.files[0]) return;
    const r = new FileReader();
    r.onload = e => {
        const p = document.getElementById('prev-img');
        p.src = e.target.result; p.style.display = 'block';
        document.querySelector('#zone-img .upload-label').style.display = 'none';
    };
    r.readAsDataURL(input.files[0]);
}
function previewVid(input) {
    if (!input.files[0]) return;
    const p = document.getElementById('prev-vid');
    p.src = URL.createObjectURL(input.files[0]); p.style.display = 'block';
    document.querySelector('#zone-vid .upload-label').style.display = 'none';
}
</script>
@endpush
@endsection

