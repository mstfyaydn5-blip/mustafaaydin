<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $posts = Post::orderBy('created_at', 'DESC')->get();
        return view('posts.index' , compact('posts'));
    }



    public function postsTrashed()
    {
        $posts = Post::onlyTrashed()->where('user_id', auth()->user()->id)->get();
        return view('posts.trashed', compact('posts'));
    }



    public function create()
    {
        $tags = Tag::all();
        return view('posts.create', compact('tags'));
    }


    public function store(Request $request)
    {
          $this->validate($request, [
              'title'   => 'required',
              'content' => 'required',
              'tags' => 'required',
              'photo'   => 'required|image',
          ]);

            $post = $request->photo;
            $newPhoto = time().$post->getClientOriginalName();
            $post->move('uploads/posts/',$newPhoto);

            $post = Post::create([
                'user_id' => auth()->user()->id,
                'title'   => $request->title,
                'content' => $request->content,
                'photo'   => 'uploads/posts/'.$newPhoto,
                'slug'    => str_slug($request->title),
            ]);

            if ($request->has('tags')) {
                $post->tags()->attach($request->tags);
            }

            return redirect()->back()->with('success', 'Post created successfully!');


    }


    public function show($id)
    {
         $tags = Tag::all();
        $post = Post::find($id);

        return view('posts.show', compact('post', 'tags'));
    }


    public function edit( $id)
    {

        $post = Post::where('id', $id)->where('user_id', auth()->user()->id)->first();
        $tags = Tag::all();
        if (!$post) {
            return redirect()->back()->with('error', 'No post found!');
        }
        return view('posts.edit')->with('post', $post)->with('tags', $tags);
    }


    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        $this->validate($request, [
            'title'   => 'required',
            'content' => 'required',
        ]);

        if ($request->has('photo')) {
            $photo = $request->photo;
            $newPhoto = time().$photo->getClientOriginalName();
            $photo->move('uploads/posts/', $newPhoto);
            $post->photo = 'uploads/posts/'.$newPhoto;
        }

        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();
        $post->tags()->sync($request->tags);

        return redirect()->back()->with('success', 'Post updated successfully!');
    }


    public function destroy( $id)
    {
        $post = Post::where('id', $id)->where('user_id', auth()->user()->id)->first();
        if (!$post) {
            return redirect()->back()->with('error', 'No post found!');
        }
        $post->delete();
        return redirect()->back()->with('success', 'Post deleted successfully!');
    }

    public function hdelete( $id)
    {
        $post = Post::withTrashed()->where('id', $id)->first();
        $post->forceDelete();
        return redirect()->back()->with('success', 'Post permanently deleted successfully!');
    }

    public function restore( $id)
    {
        $post = Post::withTrashed()->where('id', $id)->first();
        $post->restore();
        return redirect()->back()->with('success', 'Post restored successfully!');
    }
}
