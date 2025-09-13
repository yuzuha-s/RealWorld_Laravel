<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // 記事一覧を表示
    public function index()
    {
        $articles = Article::latest('updated_at')->simplePaginate(5);
        return view('home', compact('articles'));
    }

    // 記事を新規作成する
    public function create()
    {
        return view('create');
    }

    // 記事を保存する
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|max:500',
            'body' => 'required',
            'add' => 'nullable|string',
        ]);

        Article::create($validated);
        // 一覧ページへリダイレクト
        return redirect()->route('index')->with('success', '記事を登録しました!');
    }

    // articleページを表示する
    public function show(string $id)
    {
        $article = Article::findOrFail($id);
        return view('article', compact('article'));
    }

    // 編集ページを表示する
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('edit', compact('article'));
    }

    // 編集内容を更新する
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|max:500',
            'body' => 'required',
            'add' => 'nullable|string',
        ]);

        $article = Article::findOrFail($id);
        $article->update($validated);
        return redirect()->route('index')->with('success', '記事を更新しました!');
    }

    // Deleteボタンで記事を削除する
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return redirect()->route('index')->with('success', '記事の削除が完了しました！');
    }
}
