<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        //select * from posts;
        $postsFromDB = Post::with('user')->paginate(3);

        //id, title (Var char), description(TEXT), created_at, updated_at

        return view('posts.index', ['posts' => $postsFromDB]);
    }

    public function showHome()
    {
        // جلب أحدث 3 نشاطات مع تحميل المستخدمين المرتبطين بكل منشور
        $posts = Post::with('user') // تحميل العلاقة مع المستخدم
        ->orderBy('created_at', 'desc') // ترتيب المنشورات حسب تاريخ الإنشاء
        ->paginate(3); // التصفية مع التصفح عبر الصفحات (paginate)

        return view('mag-kanoon.home', ['posts' => $posts]);
    }





    //convention over configuration
    public function show(Post $post) //type hinting
    {
        //select * from posts where id = $postId limit 1;
//        $singlePostFromDB = Post::find($postId); //model object
//        $singlePostFromDB = Post::findOrFail($postId); //model object

//        if(is_null($singlePostFromDB)) {
//            return to_route('posts.index');
//        }

//        $singlePostFromDB = Post::where('id', $postId)->first(); //model object

//        $singlePostFromDB = Post::where('id', $postId)->get(); //collection object


//        Post::where('title', 'php')->first() //select * from posts where title = 'php' limit 1;
//        Post::where('title', 'php')->get() //select * from posts where title = 'php';


        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {
        //select * from users;
        $users = User::all();

        return view('posts.create', ['users' => $users]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $post = new Post();
        $post->title = $validated['title'];
        $post->description = $validated['description'];

        // Check if image was uploaded
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('post_images', 'public');
            $post->image_path = $imagePath;
        } else {
            // Set a default image or null if no image is uploaded
            $post->image_path = null; // Or set to a default image path like 'post_images/default.jpg'
        }

        $post->save();
        return redirect()->route('posts.index')->with('success', 'تم إنشاء المنشور بنجاح مع الصورة');

        // Add a specific success message based on whether an image was uploaded

    }
    public function edit(Post $post)
    {
        //select * from users;
        $users = User::all();

        return view('posts.edit', ['users' => $users, 'post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120', // رفعت الحد إلى 5MB مثلاً
        ], [
            'title.required' => 'يرجى إدخال العنوان.',
            'description.required' => 'يرجى كتابة الوصف.',
            'image.image' => 'يجب أن يكون الملف صورة.',
            'image.mimes' => 'صيغة الصورة يجب أن تكون jpeg, png, jpg, gif, أو svg.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميغابايت.',
        ]);

        $post->title = $validated['title'];
        $post->description = $validated['description'];

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة إن وجدت
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            // رفع الصورة الجديدة
            $imagePath = $request->file('image')->store('post_images', 'public');
            $post->image_path = $imagePath;
        }

        $post->save();

        return redirect()->route('posts.index')->with('success', 'تم تحديث المنشور بنجاح.');
    }

    public function destroy($postId)
    {
        //1- delete the post from database
            //select or find the post
            //delete the post from database
        $post = Post::find($postId);
        $post->delete();
        return redirect()->back()->with('success', 'تم حذف النشاط بنجاح!');

        Post::where('id', $postId)->delete();

        //2- redirect to posts.index
        return to_route('posts.index');

    }
}
