@extends('layouts.app')

@section('content')


<div class="container text-center">
  <div class="row">
    <div class="col">
      <div class="jumbotron">
          <h1 style="margin-right: 700px" class="display-4">Create Tag</h1>
          <a style="margin-right: 850px" class="btn btn-success" href="{{route('tags.index')}}">All Tags</a>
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
      <form  action="{{ route('tags.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
  <div class="form-group">
    <label for="exampleFormControlInput1" style="margin-left: -1030px">Name</label>
    <input type="text" name="tag" class="form-control">
  </div>


    <div class="form-group">
    <button type="submit" class="btn btn-danger" style="margin-left: -1030px">Create</button>
    </div>
</form>
    </div>
  </div>
</div>


@endsection


