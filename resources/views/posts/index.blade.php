@extends('layouts.app')

@section('content')

<div class="container">
  <div class="row">
    <div class="col">
       <div class="jumbotron">
          <h1 class="display-4">All Photos</h1>
          <a class="btn btn-success" href="{{route('post.create')}}">Create Post</a>
          <a class="btn btn-danger" href="{{route('posts.trashed')}}">Trash<i class="fa-solid fa-trash"></i></a>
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
              <th scope="col">Date</th>
              <th scope="col">User</th>
              <th scope="col">Photo</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          @php
              $i = 1;
          @endphp
                <tbody>
        @foreach ($posts as $item)
          <tr>
            <th scope="row">{{ $i++ }}</th>
            <td>{{ $item->title }}</td>
            <td>{{ $item->created_at->diffForHumans() }}</td>
            <td>{{ $item->user->name }}</td>

            <td>
              <img src="{{URL::asset($item->photo) }}"
                   alt=""
                   class="img-thumbnail"
                   style="width:100px; height:100px; object-fit:cover;">
            </td>

            <td>
                 <a href="{{ route('post.show', $item->id) }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-eye"></i>
              </a>

              @if ($item->user_id == auth()->user()->id)
                <a href="{{ route('post.edit', $item->id) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>
                <form action="{{ route('post.destroy', $item->id) }}"
                    method="POST"
                    style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>

              @endif



            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

@else
  <div class="col">
    <div class="alert alert-danger" role="alert">
      No posts.
    </div>
  </div>
@endif

  </div>
</div>@endsection
