<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ArticleController extends Controller
{
    public function __construct() 
    {
        //
    }

    public function index(Request $request)
    {

        if (!Auth::check()) {
            return Redirect::route("login")
                ->with("error","Пользователь не авторизован");
        }

        $query = Article::with(['author', 'category', 'comments'])
            ->where('is_published', true)
            ->latest();

        if ($request->has('category') && $request->category != 'all') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(10);
        $categories = Category::all();

        return Inertia::render("Index", compact('articles', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return Inertia::render('Create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'category_id' => 'required|exists:Category,id',
            'image' => 'nullable|image|max:2048'
        ]);

        $article = new Article();
        $article->title = $validated['title'];
        $article->content = $validated['content'];
        $article->category_id = $validated['category_id'];
        $article->author_id = Auth::id();
        $article->is_published = $request->has('is_published');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $article->image = $path;
        }

        $article->save();

        return redirect()->route('Show', $article->id)
            ->with('success', 'Статья успешно создана!');
    }

    public function show($id)
    {
        $article = Article::with(['author', 'category', 'comments.author'])
            ->findOrFail($id);

        $article->increment('views');

        return Inertia::render('Show', compact('article'));
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if (Auth::id() !== $article->author_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для редактирования этой статьи');
        }

        $categories = Category::all();
        return Inertia::render('Edit', compact('article', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (Auth::id() !== $article->author_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для редактирования этой статьи');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'category_id' => 'required|exists:Category,id',
            'image' => 'nullable|image|max:2048'
        ]);

        $article->title = $validated['title'];
        $article->content = $validated['content'];
        $article->category_id = $validated['category_id'];
        $article->is_published = $request->has('is_published');

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            
            $path = $request->file('image')->store('articles', 'public');
            $article->image = $path;
        }

        if ($request->has('delete_image') && $article->image) {
            Storage::disk('public')->delete($article->image);
            $article->image = null;
        }

        $article->save();

        return redirect()->route('Show', $article->id)
            ->with('success', 'Статья успешно обновлена!');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if (Auth::id() !== $article->author_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для удаления этой статьи');
        }

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('Index')
            ->with('success', 'Статья успешно удалена!');
    }

    /*
    public function myArticles()
    {
        $articles = Article::where('author_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('articles.my', compact('articles'));
    }
    */
}
