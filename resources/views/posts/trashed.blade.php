@extends('layouts.app')

@section('content')

<div class="container">
  <div class="row">
    <div class="col">
       <div class="jumbotron">
          <h1 class="display-4">All Trashed Posts</h1>
          <a class="btn btn-success" href="{{route('posts')}}">Back</a>

      </div>
    </div>
  </div>  <div class="row">
    @if ($posts->count() > 0)
      <div class="col">
        <table class="table">
          <thead class="thead-dark">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Title</th>
              <th scope="col">User</th>
              <th scope="col">Photo</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>      <tbody>
        @foreach ($posts as $item)
          <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $item->title }}</td>
            <td>{{ $item->user->name }}</td>

            <td>
              <img src="{{URL::asset($item->photo) }}"
                   alt=""
                   class="img-thumbnail"
                   style="width:100px; height:100px; object-fit:cover;">
            </td>

            <td>
              <form action="{{ route('post.hdelete', $item->id) }}"
                    method="POST"
                    style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fa-solid fa-trash"></i>
                </button>
                <a href="{{ route('post.restore', $item->id) }}" class="btn btn-warning btn-sm">
                  <i class="fa-solid fa-rotate-left"></i>
                </a>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

@else
  <div class="col">
    <div class="alert alert-danger" role="alert">
     Empty trash
    </div>
  </div>
@endif

  </div>
</div>@endsection
