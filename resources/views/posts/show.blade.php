@extends('layouts.app')

@section('content')


<div class="container text-center">
  <div class="row">
    <div class="col">
              <div class="card" style="width: 18rem;">
       <img src="{{URL::asset($post->photo) }}" class="card-img-top" alt="{{ $post->title }}">
   <div class="card-body">
    <h5 class="card-title">{{ $post->title }}</h5>
     <p class="card-text">{{ $post->content }}</p>

    @foreach ($tags as $item)
        <div class="form-check form-check-inline">
            <label class="form-label" for="tag{{ $item->id }}">
                {{ $item->tag }}
            </label>-
        </div>
    @endforeach

     <p> Created at: {{ $post->created_at->diffForHumans() }}</p>
     <p> Updated at: {{ $post->updated_at->diffForHumans() }}</p>
      <a href="{{ route('posts') }}" class="btn btn-primary">Back</a>
      </div>
    </div>
   </div>
    </div>
</div>
</div>


@endsection


