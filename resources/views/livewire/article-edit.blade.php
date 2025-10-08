<form class="mt-5" enctype="multipart/form-data" wire:submit.prevent="articleUpdate">
    @csrf
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="mb-3">
        <label for="title" class="form-label">Nome:</label>
        <input type="text" class="form-control" id="title" wire:model="title">
    </div>
    <div class="mb-3">
        <label for="body" class="form-label">Descrizione:</label>
        <textarea class="form-control" id="body" cols="30" rows="10" wire:model="body"></textarea>
    </div>
    <div class="mb-3">
        @if ($article->img)
        <p class="h5">Vecchia Immagine</p>
        <img src="{{ Storage::url($article->img) }}" alt="immagine di {{$article->title}}">
        @else
        <p class="text-center fst-italic fw-bold">L'articolo non ha immagini associate</p>
        @endif
    </div>
    <div class="mb-3">
        <label for="img" class="form-label">Immagine:</label>
        <input type="file" class="form-control" wire:model="img">
    </div>
    <div class="mb-5 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">Modifica</button>
    </div>
</form>