<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Blog\Services\BlogService;
use Modules\Blog\Entities\Post;
use Modules\Blog\Http\Requests\PostRequest;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    protected $blogService;

    /**
     * Dependency injection of the service.
     */
    public function __construct(BlogService $blogService)
    {
        $this->blogService = $blogService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['category', 'author'])->orderByDesc('id')->paginate(10);
        return view('blog::backend.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = $this->blogService->getCategories();
        return view('blog::backend.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();

            // Image handling could be moved to service, but we keep it here as simple example
            if ($request->hasFile('featured_image')) {
                $path = $request->file('featured_image')->store('blogs', 'public');
                $data['featured_image'] = $path;
            }

            $this->blogService->createPost($data);

            return redirect()->route('admin.blog.index')->withFlashSuccess(__('The blog post was successfully created.'));
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withFlashDanger(__('There was a problem creating blog post.'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = $this->blogService->getCategories();
        return view('blog::backend.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('featured_image')) {
                $path = $request->file('featured_image')->store('blogs', 'public');
                $data['featured_image'] = $path;
            }

            $this->blogService->updatePost($post, $data);

            return redirect()->route('admin.blog.index')->withFlashSuccess(__('The blog post was successfully updated.'));
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withFlashDanger(__('There was a problem updating blog.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->blogService->deletePost($post);
        return redirect()->route('admin.blog.index')->withFlashSuccess(__('The blog post was successfully deleted.'));
    }
}
