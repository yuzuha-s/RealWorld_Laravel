<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AdminArticleController extends Controller
{
    // 管理者ページで記事一覧を表示
    public function index()
    {
        $articles = AdminArticle::latest('updated_at')->simplePaginate(5);
        return view('admin.home', compact('articles'));
    }

    public function create()
    {
        //
    }

    // 記事を保存する
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|max:500',
            'body' => 'required',
            'add' => 'nullable|string',
            'author' => 'required|max:10',
            'image' => 'required|file|image|max:2000',
        ]);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $validated['image'] = $path; // DB に保存するのはパス
        }

        AdminArticle::create($validated);

        // 一覧ページへリダイレクト
        return redirect()->route('admin.home')->with('success', '記事を登録しました!');
    }

    // articleページを表示する
    public function show(string $id)
    {

        $article = AdminArticle::findOrFail($id);
        return view('admin.article', compact('article'));
    }

    // 編集ページを表示する
    public function edit(string $id)
    {
        $article = AdminArticle::findOrFail($id);
        return view('admin.edit', compact('article'));
    }

    // 編集内容を更新する
    public function update(Request $request, string $id)
    {
        $article = AdminArticle::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|max:500',
            'body' => 'required',
            'add' => 'nullable|string',
            'author' => 'required|max:10',
            'image' => 'nullable|file|image|max:2000', 
        ]);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $validated['image'] = $path;
        }
        $article->update($validated);
        return redirect()->route('admin.home')->with('success', '記事を変更しました！');
    }

    // Deleteボタンで記事を削除する
    public function destroy(string $id)
    {
        $article = AdminArticle::findOrFail($id);
        $article->delete();
        return redirect()->route('admin.home')->with('success', '記事の削除が完了しました');
    }
}
