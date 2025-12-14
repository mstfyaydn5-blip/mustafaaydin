@extends('layouts.app')

@section('content')

<div class="container">
  <div class="row">
    <div class="col">
       <div class="jumbotron">
          <h1 class="display-4">All Photos</h1>
          <a class="btn btn-success" href="{{route('tags.create')}}">Create Tag</a>
      </div>
    </div>
  </div>  <div class="row">
    @if ($tags->count() > 0)
      <div class="col">
        <table class="table">
          <thead class="thead-dark">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Name</th>
                <th scope="col">Actions</th>

            </tr>
          </thead>
          @php
              $i = 1;
          @endphp
                <tbody>
        @foreach ($tags as $item)
          <tr>
            <th scope="row">{{ $i++ }}</th>
            <td>{{ $item->tag }}</td>


            <td>
              <a href="{{ route('tags.edit', $item->id) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>

              <form action="{{ route('tags.destroy', $item->id) }}"
                    method="POST"
                    style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fa-solid fa-trash"></i>
                </button>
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
    Not Tags Found.
    </div>
  </div>
@endif

  </div>
</div>
@endsection
