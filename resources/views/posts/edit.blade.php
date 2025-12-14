@extends('layouts.app')

@section('content')


<div class="container text-center">
  <div class="row">
    <div class="col">
      <div class="jumbotron">
          <h1 style="margin-right: 700px" class="display-4">Edit Post</h1>
          <a style="margin-right: 850px" class="btn btn-success" href="{{route('posts')}}">All Posts</a>
      </div>
    </div>
</div>
  <div class="row">
      @if (count($errors) > 0)
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
      @endif

    <div class="col">
<form action="{{ route('post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $post->title }}">
    </div>

    <div class="form-group">
    @foreach ($tags as $item)
        <div class="form-check form-check-inline">
            <input class="form-control" type="checkbox"
                   name="tags[]" value="{{ $item->id }}" id="tag{{ $item->id }}"
                     @foreach ($post->tags as $item2 => $postTag)
                        @if ($postTag->id == $item->id)
                            checked
                        @endif
                     @endforeach
                   >

            <label class="form-label" for="tag{{ $item->id }}">
                {{ $item->tag }}
            </label>
        </div>
    @endforeach
</div>

    <div class="form-group">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="3">{{ $post->content }}</textarea>
    </div>

    <div class="form-group">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary mt-3">Update</button>
</form>
    </div>
  </div>
</div>


@endsection


