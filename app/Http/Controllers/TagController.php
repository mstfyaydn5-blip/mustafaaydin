<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('tags.index')->with('tags', $tags);
    }

    public function create()
    {
        $tags = Tag::all();
        return view('tags.create')->with('tags', $tags);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'tag' => 'required',
        ]);

        Tag::create([
            'tag' => $request->tag,
        ]);

        return redirect()->back()->with('success', 'Tag created successfully!');
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('tags.edit')->with('tag', $tag);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'tag' => 'required',
        ]);

        $tag = Tag::findOrFail($id);
        $tag->tag = $request->tag;
        $tag->save();

        return redirect()->back()->with('success', 'Tag updated successfully!');
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();
        return redirect()->back()->with('success', 'Tag deleted successfully!');
    }
}
