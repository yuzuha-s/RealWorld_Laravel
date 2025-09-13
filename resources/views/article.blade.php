@extends('layouts.default')
@section('title', 'Article — Conduit')

@section('content')

    <div class="article-page">
        <div class="banner">
            <div class="container">
                <h1>{{ $article->title }}</h1>

                <div class="article-meta">
                    {{-- ステップ2 --}}
                    {{-- <a class="btn btn-sm btn-outline-secondary" href="{{ route('edit', $article->id) }}">
                        <i class="ion-edit"></i> Edit Article
                    </a>
                    <form action="{{ route('destroy', $article->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="ion-trash-a"></i> Delete Article
                        </button>
                    </form> --}}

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
            <a href="/" class="btn btn-lg pull-xs-right btn-primary" type="submit">Edit</a>

        </div>
    </div>
@endsection
