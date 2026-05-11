<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Lesson;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $slug)
    {   
        $lesson = Lesson::where('slug', $slug)->with(['comments.user'])->first();

        if (!$lesson) {
            return statusResponse(404, "Không tìm thấy bài học!");
        }

        foreach ($lesson->comments as $comment) {
            $userInfo = UserInfo::where('user_id', $comment->user_id)->first();
            $comment->avatar = $userInfo?->avatar;
            $comment->name = $userInfo?->name;
            $comment->username = $comment->user?->username;
        }
        return $lesson;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request)
    {
        $user = Auth::user()->id;
        $comment = new Comment();
        $comment->fill($request->all());
        $comment->user_id = $user;
        $comment->save();

        return statusResponse(200, 'Thêm mới thành công!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentRequest $request)
    {
        $user_id = Auth::user()->id;

        $comment = Comment::findOrFail($request->id);

        if($comment->user_id != $user_id){
            return statusResponse(403, 'Bạn không có quyền chỉnh sửa bình luận này!');
        }

        $comment->fill($request->all());
        $comment->user_id = $user_id;
        $comment->save();

        return statusResponse(200, 'Cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user_id = Auth::user()->id;
        $comment = Comment::findOrFail($id);

        // Kiểm tra ownership: chỉ cho phép xóa bình luận của chính mình
        if ($comment->user_id != $user_id) {
            return statusResponse(403, 'Bạn không có quyền xóa bình luận này!');
        }

        Comment::destroy($id);

        return statusResponse(200, 'Xóa bình luận thành công!');
    }
}
