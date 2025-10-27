<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Comment;
use App\Models\Admin\CommentReply;

class CommentController extends Controller
{
    /**
     * Hiển thị tất cả bình luận (chỉ những bình luận gốc).
     */
    public function index()
    {
        // Eager-load quan hệ user và product để tránh N+1
        $comments = Comment::with(['user', 'product'])
            ->latest()
            ->get();

        return view('admin.comment.index', compact('comments'));
    }

    /**
     * Bật/tắt hiển thị bình luận.
     */
    public function toggle(Comment $comment)
    {
        // Đảo ngược is_active
        $comment->is_active = !$comment->is_active;
        $comment->save();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Đã cập nhật trạng thái bình luận.');
    }

    /**
     * Hiển thị tất cả phản hồi.
     */
    public function replies()
    {
        // Eager-load comment→product, user (người trả lời), replyUser (người được trả lời)
        $replies = CommentReply::with(['comment.product', 'user', 'replyUser'])
            ->latest()
            ->get();

        // ✅ Sửa đúng tên file view reply.blade.php
        return view('admin.comment.reply', compact('replies'));
    }

    /**
     * Bật/tắt hiển thị phản hồi.
     */
    public function toggleReply(CommentReply $reply)
    {
        $reply->is_active = !$reply->is_active;
        $reply->save();

        return redirect()
            ->route('admin.comments.replies.index')
            ->with('success', 'Đã cập nhật trạng thái phản hồi.');
    }
}
