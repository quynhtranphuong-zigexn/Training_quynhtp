<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return 'GET /tasks - Danh sách tasks';
    }

    public function show(string $id)
    {
        return "GET /tasks/{$id} - Xem task có ID = {$id}";
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        return "POST /tasks - Nhận dữ liệu tạo mới: {$data['title']}";
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        return "PUT /tasks/{$id} - Cập nhật ID = {$id} với title: {$data['title']}";
    }

    public function destroy(string $id)
    {
        return "DELETE /tasks/{$id} - Xóa task có ID = {$id}";
    }
}
