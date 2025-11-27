<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BenchmarkPostQuery extends Command
{
    protected $signature = 'bench:posts';
    protected $description = 'Benchmark posts queries';

    public function handle(): int
    {
        $start = microtime(true);
        DB::table('posts')->join('users', 'users.id', '=', 'posts.user_id')->where('posts.status', 'published')->count();
        $qb = microtime(true) - $start;

        $start = microtime(true);
        \App\Models\Post::with('user')->published()->withCount('comments')->get();
        $eloquent = microtime(true) - $start;

        $this->info("Query Builder: {$qb}s");
        $this->info("Eloquent: {$eloquent}s");
        return self::SUCCESS;
    }
}
