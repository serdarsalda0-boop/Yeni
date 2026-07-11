<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Answer $answer)
    {
        $this->authorize('create', Comment::class);

        $validated = $request->validate([
            'content' => 'required|min:5|max:500',
        ]);

        $answer->comments()->create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        Auth::user()->addPoints(1);

        return back()->with('success', 'Yorum başarıyla eklendi!');
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|min:5|max:500',
        ]);

        $comment->update($validated);

        return back()->with('success', 'Yorum başarıyla güncellendi!');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Yorum başarıyla silindi!');
    }
}