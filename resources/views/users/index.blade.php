@extends('layouts.app')

@section('content')

<div class="container">
  <div class="row">
    <div class="col">
       <div class="jumbotron">
          <h1 class="display-4">All Users</h1>
          <a class="btn btn-success" href="{{route('users.create')}}">Create User</a>
      </div>
    </div>
  </div>  <div class="row">
    @if ($users->count() > 0)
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
        @foreach ($users as $item)
          <tr>
            <th scope="row">{{ $i++ }}</th>
            <td>{{ $item->name }}</td>


            <td>
              <a href="{{ route('users.edit', $item->id) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>

              <form action="{{ route('users.destroy', $item->id) }}"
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
    Not Users Found.
    </div>
  </div>
@endif

  </div>
</div>
@endsection
