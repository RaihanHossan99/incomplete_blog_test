<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Pest\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        return view("admin.admin-dashboard", compact("totalUsers"));
    }


    // post page
    public function createPost()
    {
        return view("admin.post.createPost");
    }

    // post create
    public function postSubmit(Request $request)
    {
        $validator = validator::make($request->all(), [
            "image" => "required|image|mimes:png,jpg,jpeg,webp|max:2048",
            'name' => "required|string|max:255|unique:posts,name",
            'slug' => "required|string|max:255|unique:posts,slug",
            'description' => "required|string|unique:posts,description",
            'area' => "required|string|max:255"
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $post = new Post();
        if ($request->hasFile("image")) {
            $image = $request->file("image");
            $uniqueName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('post'), $uniqueName);
            $post->image = $uniqueName;
        }
        $post->name = $request->input("name");
        $post->slug = $request->input("slug");
        $post->description = $request->input("description");
        $post->area = $request->input("area");
        $post->save();
        return redirect()->back()->with("success", "Your post has been submitted. Thank You!");;
    }
    public function postPage()
    {
        $categories = Post::all();
        return view("admin.post.home", ["posts" => $categories]);
    }

    // post edit
    public function editPage($id)
    {
        $data = Post::findOrFail($id);
        return view("admin.post.edit", ["data" => $data]);
    }

    // post update
    public function updatePost(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        // Validation
        $validator = Validator::make($request->all(), [
            "image" => "nullable|image|mimes:png,jpg,jpeg,webp|max:2048",
            'name' => "required|string|max:255|unique:posts,name," . $post->id,
            'slug' => "required|string|max:255|unique:posts,slug," . $post->id,
            'description' => "required|string",
            'area' => "required|string|max:255"
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // IMAGE UPDATE
        if ($request->hasFile("image")) {
            // delete old image
            if ($post->image && file_exists(public_path("post/" . $post->image))) {
                unlink(public_path("post/" . $post->image));
            }

            // upload new image
            $image = $request->file("image");
            $uniqueName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('post'), $uniqueName);
            $post->image = $uniqueName;
        }

        // UPDATE FIELDS
        $post->name = $request->input("name");
        $post->slug = $request->input("slug");
        $post->description = $request->input("description");
        $post->area = $request->input("area");

        // SAVE
        $post->save();

        return redirect()->back()->with("success", "Post updated successfully!");
    }

    // delete post
    public function deletePost($id)
    {
        $post = Post::findOrFail($id);
        // delete old image
        if ($post->image && file_exists(public_path("post/" . $post->image))) {
            unlink(public_path("post/" . $post->image));
        }
        // record dlt
        $post->delete();
    }

    public function showFile(){
        $users = User::all();
        return view("admin.active-user", compact("users"));
    }
}
