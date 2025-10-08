<div class="row min-vh-100 justify-content-center align-items-center">
    <div class="col-12">
        <h2 class="display-6 text-center">Tutti i nostri articoli</h2>
    </div>
    @foreach ($articles as $article)
       <div class="col-12 col-md-4 mb-4">
           <div class="card mx-auto" style="width: 18rem;">
  <img src="{{!$article->img ? 'https://picsum.photos/200/300' : Storage::url($article->img)}}" class="card-img-top cardImg" alt="Immagine dell'articolo {{$article->title}}">
  <div class="card-body">
    <h5 class="card-title">{{$article->title}}</h5>
    <div class="row justify-content-around align-items-center">
        <div class="col-6">
            <a href="{{route('article.show', compact('article'))}}" class="btn btn-primary">Leggi di più</a>
        </div>
        <div class="col-6">
         @auth
         @if (Auth::id() === $article->user_id)
         <a href="{{route('article.edit', compact('article'))}}" class="btn btn-outline-warning">Modifica l'articolo</a>
         @endif
         @endauth
  </div>
</div>
       </div>
    @endforeach
</div>