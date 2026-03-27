<?php

namespace Modules\Blog\Services;

use Exception;
use Illuminate\Support\Str;
use Modules\Blog\Entities\Post;
use Modules\Blog\Entities\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogService
{
    /**
     * Get all active categories.
     */
    public function getCategories()
    {
        return Category::where('status', true)->get();
    }

    /**
     * Create a new post.
     * 
     * @param array $data
     * @throws Exception
     */
    public function createPost(array $data)
    {
        DB::beginTransaction();
        try {
            $data['slug'] = Str::slug($data['title']);
            if (isset($data['status']) && $data['status'] === 'published' && !isset($data['published_at'])) {
                $data['published_at'] = now();
            }

            $post = Post::create($data);
            DB::commit();

            return $post;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Problem creating post: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update an existing post.
     * 
     * @param Post $post
     * @param array $data
     * @throws Exception
     */
    public function updatePost(Post $post, array $data)
    {
        DB::beginTransaction();
        try {
            if (isset($data['title'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            if (isset($data['status']) && $data['status'] === 'published' && !$post->published_at) {
                $data['published_at'] = now();
            }

            $post->update($data);
            DB::commit();

            return $post;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Problem updating post: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete a post.
     */
    public function deletePost(Post $post)
    {
        return $post->delete();
    }
}
