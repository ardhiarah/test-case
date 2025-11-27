<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return response('author posts index');
    }
    public function create()
    {
        return response('author posts create');
    }
    public function store(Request $request)
    {
        return response('author posts store', 201);
    }
    public function edit(int $id)
    {
        return response("author posts edit {$id}");
    }
    public function update(Request $request, int $id)
    {
        return response("author posts update {$id}");
    }
    public function destroy(int $id)
    {
        return response('', 204);
    }
}
