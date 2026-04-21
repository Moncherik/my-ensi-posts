<?php

namespace App\Http\ApiV1\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostsController extends Controller
{
    public function createPost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|integer',
        ]);
        $post = Post::create([
            'title'   => $request->input('title'),
            'content' => $request->input('content'),
            'user_id' => $request->input('user_id'),
            'rating'  => $request->input('rating', 0),
        ]);

        return response()->json($post, 201);
    }
    public function index()
    {
        return Post::all();
    }
    public function store(Request $request)
    {
	$request->validate([
	     'title'   =>'required|string|max: 100',
	     'content' =>'required|string|max: 300'
	]);
	$post = Post::create([
	     'title'  => $request->input('title'),
	     'content'=> $request->input('content'),
	     'user_id'=>1,
	     'rating' =>0
	     ]);
	return response()->json($post, 201);
    }
    public function destroyPost($id) {
	     Post::findOrFail($id)->delete();
	     return response()->json(['message' => 'Пост удалён'], 200);
	}
    public function update(Request $request, $id){
	$post = Post::findOrFail($id);
	$request->validate([
		'title' => 'required|string|max:100',
		'content'=> 'required|string|max:300',
	]);
	$post->update([
		'title'  =>$request->input('title'),
		'content'=>$request->input('content'),
	]);
        return response()->json($post);
	}
}
