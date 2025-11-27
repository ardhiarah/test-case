<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostFilterRequest;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(PostFilterRequest $request)
    {
        $status = $request->validated('status');
        $from = $request->validated('from');
        $to = $request->validated('to');
        $keyword = $request->validated('keyword');
        $approach = $request->validated('approach') ?? 'eloquent';

        if ($approach === 'query_builder') {
            $query = DB::table('posts')->join('users', 'users.id', '=', 'posts.user_id')->select('posts.*', 'users.name as user_name');
            if ($status) $query->where('posts.status', $status);
            if ($from && $to) $query->whereBetween('posts.created_at', [$from, $to]);
            if ($keyword) $query->where('users.name', 'like', "%{$keyword}%");
            return $query->orderByDesc('posts.created_at')->paginate(20);
        }

        if ($approach === 'hybrid') {
            $query = Post::query()->with('user')->withCount('comments');
            if ($status) $query->where('status', $status);
            if ($from && $to) $query->whereBetween('created_at', [$from, $to]);
            if ($keyword) $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            return $query->orderByDesc('comments_count')->paginate(20);
        }

        $query = Post::query()->with('user');
        if ($status) $query->where('status', $status);
        if ($from && $to) $query->whereBetween('created_at', [$from, $to]);
        if ($keyword) $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
        return $query->orderByDesc('created_at')->paginate(20);
    }
}
