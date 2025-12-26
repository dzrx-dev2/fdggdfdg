<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class CommentController extends Controller
{
    public function store(Request $request, $articleId)
    {
        $article = Article::findOrFail($articleId);

        $validated = $request->validate([
            'content' => 'required|string|min:3|max:1000'
        ]);

        $comment = new Comment();
        $comment->article_id = $articleId;
        $comment->user_id = Auth::id();
        $comment->content = $validated['content'];
        $comment->save();

        $article->increment('comments_count');

        return redirect()->route('show', $articleId . '#comments')
            ->with('success', 'Комментарий успешно добавлен!');
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        if (Auth::id() !== $comment->user_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для редактирования этого комментария');
        }

        $validated = $request->validate([
            'content' => 'required|string|min:3|max:1000'
        ]);

        $comment->content = $validated['content'];
        $comment->is_edited = true;
        $comment->save();

        return Redirect::route('show', $comment->article_id . '#comments')
            ->with('success', 'Комментарий успешно обновлен!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        if (Auth::id() !== $comment->user_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для удаления этого комментария');
        }

        $articleId = $comment->article_id;
        
        $article = Article::find($articleId);
        if ($article && $article->comments_count > 0) {
            $article->decrement('comments_count');
        }

        $comment->delete();

        return redirect()->route('show', $articleId . '#comments')
            ->with('success', 'Комментарий успешно удален!');
    }
}