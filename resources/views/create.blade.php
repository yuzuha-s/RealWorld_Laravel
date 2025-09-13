@extends('layouts.default')
@section('title', 'Create — Conduit')

@section('content')
    <div class="editor-page">
        <div class="container page">
            <div class="row">
                <div class="col-md-10 offset-md-1 col-xs-12">
                    <ul class="error-messages">
                        <li>That title is required</li>
                    </ul>

                    <form action="{{ route('store') }}" method="POST">
                        @csrf
                        <fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control form-control-lg" placeholder="Article Title"
                                    name="title" value="{{ old('title') }}" />
                                @error('title')
                                    <div class="error-messages">{{ $message }}</div>
                                @enderror
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" placeholder="What's this article about?"
                                    name="about" value="{{ old('about') }}" />
                                @error('about')
                                    <div class="error-messages">{{ $message }}</div>
                                @enderror
                            </fieldset>
                            <fieldset class="form-group">
                                <textarea class="form-control" rows="8" placeholder="Write your article (in markdown)" name="body">{{ old('body') }}</textarea>
                                @error('body')
                                    <div class="error-messages">{{ $message }}</div>
                                @enderror
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" placeholder="Enter tags" name="add" />
                                <div class="tag-list">
                                    <span class="tag-default tag-pill"> <i class="ion-close-round">tag</i></span>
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
