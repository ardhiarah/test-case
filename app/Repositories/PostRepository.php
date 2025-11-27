<?php

namespace App\Repositories;

use App\Repositories\Contracts\PostRepositoryInterface;
use App\Models\Post;

class PostRepository implements PostRepositoryInterface
{
    public function find(int $id): ?Post
    {
        return Post::find($id);
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->fill($data)->save();
        return $post;
    }

    public function publish(Post $post): Post
    {
        $post->status = 'published';
        $post->published_at = now();
        $post->save();
        return $post;
    }
}
