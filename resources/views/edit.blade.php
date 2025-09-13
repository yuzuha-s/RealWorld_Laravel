@extends('layouts.default')
@section('title', 'Edit — Conduit')

@section('content')
    {{-- Create/Edit Article --}}
    <div class="editor-page">
        <div class="container page">
            <div class="row">
                <div class="col-md-10 offset-md-1 col-xs-12">
                    <ul class="error-messages">
                        <li>That title is required</li>
                    </ul>

                    <form action="{{ route('update', $article->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control form-control-lg" value="{{ $article->title }}"
                                    name="title" />
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" value="{{ $article->about }}" name="about" />
                            </fieldset>
                            <fieldset class="form-group">
                                <textarea class="form-control" rows="8" placeholder="Write your article (in markdown)" name="body">{{ $article->body }}</textarea>
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" value="{{ $article->add }}" name="add" />
                                <div class="tag-list"><input type="hidden" name="tag" value="{{ $article->tag }}">
                                    <span class="tag-default tag-pill"> <i
                                            class="ion-close-round"></i>{{ $article->tag }}</span>
                                </div>
                            </fieldset>
                            <button class="btn btn-lg pull-xs-right btn-primary" type="submit">
                                Publish Article
                            </button>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
