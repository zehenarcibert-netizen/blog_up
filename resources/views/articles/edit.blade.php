@extends('layouts.app')
@section('titre', 'Modifier — ' . $article->titre)

@section('contenu')
<div class="container form-page">
    <div class="form-card">

        <div class="form-card-header">
            <h1>✏️ Modifier l'article</h1>
            <a href="{{ route('articles.mes-articles') }}" class="btn-sm-outline">← Mes articles</a>
        </div>

        <form method="POST" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Titre --}}
            <div class="form-group">
                <label for="titre">Titre <span class="req">*</span></label>
                <input type="text" id="titre" name="titre"
                       value="{{ old('titre', $article->titre) }}" required
                       class="{{ $errors->has('titre') ? 'input-err' : '' }}">
                @error('titre')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Contenu --}}
            <div class="form-group">
                <label for="contenu">Contenu <span class="req">*</span></label>
                <textarea id="contenu" name="contenu" rows="12" required
                          class="{{ $errors->has('contenu') ? 'input-err' : '' }}">{{ old('contenu', $article->contenu) }}</textarea>
                @error('contenu')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Catégorie + Statut --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="categorie_id">Catégorie <span class="req">*</span></label>
<select id="categorie_id" name="categorie_id">
    <option value="">— Choisir —</option>

    @foreach($categories as $cat)
        <option value="{{ $cat->id }}"
        {{ old('categorie_id', $article->categorie_id) == $cat->id ? 'selected' : '' }}>
            {{ $cat->nom }}
        </option>
    @endforeach
</select>

<small style="display:block;margin-top:6px;">ou ajouter une nouvelle catégorie :</small>

<input type="text"
       name="nouvelle_categorie"
       placeholder="Nouvelle catégorie">                    @error('categorie_id')<span class="field-err">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="statut">Statut <span class="req">*</span></label>
                    <select id="statut" name="statut" required>
                        <option value="brouillon" {{ old('statut', $article->statut) === 'brouillon' ? 'selected' : '' }}>
                            ✏️ Brouillon
                        </option>
                        <option value="publie" {{ old('statut', $article->statut) === 'publie' ? 'selected' : '' }}>
                            ✅ Publié
                        </option>
                    </select>
                </div>
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label>🖼️ Image de couverture <small>(laisser vide pour conserver l'actuelle)</small></label>
                @if($article->image)
                    <div class="media-current">
                        <img src="{{ $article->image_url }}" alt="Image actuelle">
                        <small>Image actuelle</small>
                    </div>
                @endif
                <div class="upload-zone" id="zone-img">
                    <input type="file" id="input-img" name="image"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="previewImg(this)">
                    <label for="input-img" class="upload-label">
                        <span style="font-size:1.8rem;">🖼️</span>
                        <span>Changer l'image</span>
                    </label>
                    <img id="prev-img" src="" alt="" style="display:none;max-height:180px;border-radius:8px;margin-top:10px;width:100%;object-fit:cover;">
                </div>
                @error('image')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Vidéo --}}
            <div class="form-group">
                <label>🎬 Vidéo <small>(laisser vide pour conserver l'actuelle)</small></label>
                @if($article->video)
                    <div class="media-current">
                        <video controls style="max-height:100px;border-radius:6px;">
                            <source src="{{ $article->video_url }}">
                        </video>
                        <small>Vidéo actuelle</small>
                    </div>
                @endif
                <div class="upload-zone" id="zone-vid">
                    <input type="file" id="input-vid" name="video"
                           accept="video/mp4,video/quicktime,video/webm"
                           onchange="previewVid(this)">
                    <label for="input-vid" class="upload-label">
                        <span style="font-size:1.8rem;">🎬</span>
                        <span>Changer la vidéo</span>
                    </label>
                    <video id="prev-vid" controls style="display:none;width:100%;border-radius:8px;margin-top:10px;"></video>
                </div>
                @error('video')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Boutons --}}
            <div class="form-actions">
                <a href="{{ route('articles.mes-articles') }}" class="btn-sm-outline">Annuler</a>
                <button type="submit" class="btn-primary">✅ Enregistrer les modifications</button>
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
