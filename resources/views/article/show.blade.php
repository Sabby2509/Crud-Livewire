<x-layout>
    <div class="container mb-5">
        <div class="row justify-content-center my-5">
            <div class="col-12">
                <h1 class="text-center display-5">Dettagli dell'articolo: {{$article->title}}</h1>
            </div>
        </div>
        <div class="row justify-content-center my-5">
            <div class="col-12 col-md-6 d-flex flex-column align-items-center justify-content-center">
                <p class="fs-5">{{ $article->body }}</p>
                <p class="text-muted">Scritto da {{$article->user->name}}</p> 
            </div>
            <div class="col-12 col-md-6">
                <img src="{{$article->img ? Storage::url($article->img) : 'https://picsum.photos/600'}}" alt="Immagine dell'articolo {{$article->title}}" class="mx-auto heightCustom rounded shadow">
            </div>
        </div>
        @auth
            @if (Auth::id() == $article->user_id)
               <div class="row justify-content-around mt-5">
                <div class="col-6 flex-column align-items-center">
                    <livewire:article-delete :article="$article">
                </div>
                <div class="col-6 ">
                    <a href="{{ route('article.edit', compact('article'))}}" class="btn btn-outline-warning">Modifica Articolo</a>
                </div>
               </div>
            @endif
        @endauth
    </div>
</x-layout>
