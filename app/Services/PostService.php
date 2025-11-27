<?php

namespace App\Services;

use App\Repositories\Contracts\PostRepositoryInterface;
use App\Models\Post;
use App\Events\PostPublished;
use Illuminate\Support\Facades\Gate;

class PostService
{
    public function __construct(private PostRepositoryInterface $posts) {}

    public function create(int $userId, array $data): Post
    {
        $data['user_id'] = $userId;
        $data['status'] = $data['status'] ?? 'draft';
        return $this->posts->create($data);
    }

    public function update(Post $post, int $userId, array $data): Post
    {
        if (!Gate::forUser($post->user)->allows('update', $post) && $post->user_id !== $userId) {
            abort(403);
        }
        return $this->posts->update($post, $data);
    }

    public function publish(Post $post, int $userId): Post
    {
        if (!Gate::forUser($post->user)->allows('publish', $post) && $post->user_id !== $userId) {
            abort(403);
        }
        $published = $this->posts->publish($post);
        PostPublished::dispatch($published);
        return $published;
    }
}
