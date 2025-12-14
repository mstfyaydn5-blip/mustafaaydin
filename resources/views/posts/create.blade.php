@extends('layouts.app')

@section('content')


<div class="container text-center">
  <div class="row">
    <div class="col">
      <div class="jumbotron">

          <h1 style="margin-right: 700px" class="display-4">Create Post</h1>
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
    <form  action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
     @csrf
<div class="form-group">
    <label for="exampleFormControlInput1">Title</label>
    <input type="text" name="title" class="form-control">
</div>
<div class="container" style="justify-content: space-between; text-align: left; margin-bottom: 20px;">
    <h4>Tags</h4>
<div class="form-group">
    @foreach ($tags as $item)
        <div class="form-check form-check-inline">
            <input class="form-control" type="checkbox"
                   name="tags[]" value="{{ $item->id }}" id="tag{{ $item->id }}">

            <label class="form-label" for="tag{{ $item->id }}">
                {{ $item->tag }}
            </label>
        </div>
    @endforeach
</div>
</div>




    <div class="form-group">
    <label for="exampleFormControlTextarea1">Content</label>
    <textarea class="form-control" name="content"  rows="3"></textarea>
    </div>

    <div class="form-group">
    <label for="exampleFormControlInput1">Photo</label>
    <input type="file" name="photo" class="form-control">
    </div>

    <div class="form-group">
    <button type="submit" class="btn btn-danger">Save</button>
    </div>
</form>
    </div>
  </div>
</div>


@endsection


