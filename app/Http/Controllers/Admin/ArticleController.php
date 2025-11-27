<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return response('admin articles index');
    }
    public function create()
    {
        return response('admin articles create');
    }
    public function store(Request $request)
    {
        return response('admin articles store', 201);
    }
    public function edit(int $id)
    {
        return response("admin articles edit {$id}");
    }
    public function update(Request $request, int $id)
    {
        return response("admin articles update {$id}");
    }
    public function destroy(int $id)
    {
        return response('', 204);
    }
}
