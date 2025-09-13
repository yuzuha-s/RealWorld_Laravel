@extends('admin.default')
@section('title', 'AdminCreate — Conduit')

@section('content')
    <div class="editor-page">
        <div class="container page">
            <div class="row">
                <div class="col-md-10 offset-md-1 col-xs-12">
                    <ul class="error-messages">
                        <li>That title is required</li>
                    </ul>

                    @if ($errors->any())
                        <div>
                            <ul class="error-messages">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control form-control-lg" placeholder="Article Title"
                                    name="title" value="{{ old('title') }}" />
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" placeholder="What's this article about?"
                                    name="about" value="{{ old('about') }}" />
                            </fieldset>
                            <fieldset class="form-group">
                                <textarea class="form-control" rows="8" placeholder="Write your article (in markdown)" name="body">{{ old('body') }}</textarea>
                            </fieldset>
                            <fieldset class="form-group">
                                <input type="text" class="form-control" placeholder="add" name="add"
                                    value="{{ old('add') }}" />
                                <div class="tag-list">
                                    <span class="tag-default tag-pill"> <i class="ion-close-round">tag</i></span>
                                </div>
                            </fieldset>

                            <fieldset class="form-group">
                                <input type="text" class="form-control" placeholder="Author?" name="author"
                                    value="{{ old('author') }}" />
                            </fieldset>

                            <fieldset class="form-group">
                                <label class="block text-sm font-medium mb-2" for="image">Author-image</label>
                                <div class="flex items-end">
                                    <img id="previewImage" src="/images/admin/noimage.jpg"
                                        data-noimage="/images/admin/noimage.jpg" alt=""
                                        class="rounded-full shadow-md w-32">
                                    <input id="image" class="block w-full px-4 py-3 mb-2" type="file"
                                        accept='image/*' name="image">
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
