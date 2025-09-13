@extends('admin.default')
@section('title', 'AdminArticle — Conduit')

@section('content')

    <div class="article-page">
        <div class="banner">
            <div class="container">
                <h1>{{ $article->title }}</h1>

                <div class="article-meta">
                    <a href="/admin/home">
                        <img
                            src="{{ $article->author ? asset('storage/' . $article->image) : asset('storage/images/Eric.png') }}" /></a>
                    <div class="info">
                        <a href="/profile/eric-simons" class="author">{{ $article->author ?: '閲覧者' }}</a>
                    </div>

                    @if (Auth::check() && Auth::user()->name === $article->author)
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.edit', $article->id) }}">
                            <i class="ion-edit"></i> Edit Article
                        </a>
                        <form action="{{ route('admin.destroy', $article->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="ion-trash-a"></i> Delete Article
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="container page">
            <div class="row article-content">
                <div class="col-md-12">
                    <p>{{ $article->about }}</p>
                    <h2 id="introducing-ionic">{{ $article->body }}</h2>
                    <p>{{ $article->add }}</p>
                    <ul class="tag-list">
                        <li class="tag-default tag-pill tag-outline">tag</li>
                    </ul>
                </div>
            </div>
            <a href="/admin/home" class="btn btn-lg pull-xs-right btn-primary" type="submit">Edit</a>



        </div>
    </div>
    </div>
    </div>
@endsection
