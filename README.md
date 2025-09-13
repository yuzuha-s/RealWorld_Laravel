# Conduit
Laravelを用いて構築したシンプルな記事投稿・閲覧アプリケーションです。  
閲覧者・管理者で役割を分け、記事の新規登録・編集・削除・詳細閲覧を行うことができます。  
今回はブログプラットフォームを作るRealWorldというOSSのプロジェクトで、Couduitというサイトを作成しました。  
[CouduitのGitHubはこちら](https://github.com/gothinkster/realworld/tree/main)

## 構築環境
- Ubuntu(WSL2)
- フレームワーク：Laravel 12.28.1  https://github.com/laravel/laravel 
- データベース：MySQL  version 8.0.43-0
  -  テーブル一覧の確認としてAdminerを利用  http://localhost/adminer

## セットアップ手順
1. Laravel公式リポジトリを取得する
```bash
git clone https://github.com/laravel/laravel  
```
2. 言語設定・タイムゾーンの変更をする 
```config-app.php
 // タイムゾーン設定  
'timezone => 'Asia/Tokyo',  

 // 言語設定
'locale' => env('APP_LOCALE', 'ja'),
'fallback_locale' => env('APP_FALLBACK_LOCALE', 'ja'),
```

```.env
// 言語設定  
APP_LOCALE=ja
APP_FALLBACK_LOCALE=ja
``` 

3. 日本語バリデーションのパッケージインストールをする  
※デフォルトがen英語設定になってるため
```bash
 // langファイルがない場合のみ実行
composer require laravel-lang/lang --dev
php artisan lang:publish
```
※公式や既存パッケージに日本語のPHP配列型（lang/*.php）ファイル がない場合、手動で用意する
```bash
 // 日本語用言語ファイルの取得
git clone https://github.com/blue32a/laravel-language-ja.git
```
自分のプロジェクトに`resource/lang/ja`ファイルをコピーして、`resources/lang/ja`に配置する

※公式や既存パッケージ内にはJSON型しかいためlang/vendor/からコピーはできない

4. マイグレーションを実行する
``` bash
php artisan migrate
```
5. Laravelの開発サーバー(http://127.0.0.1:8000)を起動し、アクセスを確認する
```bash
php artisan serve 
```
![alt text](image.png)

## テスト
- コード整形：Laravel Pint ✅実行済み
  ```bash
  ./vendor/bin/pint
  ```

## ページフロー図
閲覧者は記事の新規登録、記事を閲覧できます。  
管理者は記事の新規登録、記事の著者は編集、削除ができます。   
※ 編集ページで**ログインユーザー＝著者**の場合のみ編集・削除ができる。  
ユーザー登録、ログイン機能があります。
:::mermaid
graph TB
  subgraph "閲覧者 ArticleController"
    Home[/ホーム画面/]
    Create[/記事新規登録/]
    Article[/記事詳細/]
  end
  subgraph "新規登録 UserController"
    Signup[/ユーザー新規登録/]
  end
  subgraph "認証 AuthController"
    Signin[/ログイン/]
  end

  subgraph " "
  管理者AdminArticleController
    AdminHome[/管理者：ホーム/]
    AdminArticle[/管理者：記事詳細/]
    AdminEdit[/管理者=著者：記事編集/]
  end
  
    Home --> Create
    Home --> Article
    Home --> Signin
    Home --> Signup
    Signin --> |認証|AdminHome
    AdminHome --> AdminArticle
    AdminArticle -->|認証：管理者=著者| AdminEdit
    Signup --> |登録|AdminHome
    AdminEdit --> |削除・更新|AdminHome
    
:::
## ビューディレクトリ
```
─ resources
│   └── views
│       ├── admin ・・・・・管理者ページ
│       │   ├── article.blade.php
│       │   ├── create.blade.php
│       │   ├── default.blade.php　・・・・・管理者ページ共通
│       │   ├── edit.blade.php
│       │   └── home.blade.php
│       ├── login ・・・・・ログイン・ユーザー登録画面
│       │   ├── signin.blade.php
│       │   └── signup.blade.php
│       ├── layouts ・・・・・閲覧者ページ共通
│       │   └── default.blade.php
│       ├── article.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       ├── home.blade.php
│       └── welcome.blade.php
```


## ルーティング
```
routes
└── web.php
```

|ルーティング|対象者|ページ説明|
|:-----|:----:|:----|
|/ |閲覧者 |ホーム画面(記事一覧表示ページ)|
|/create| 閲覧者|記事新規登録ページ |
|/article/{id}  |閲覧者|記事詳細ページ  |
|/signin  | 閲覧者|ログインページ |
|/signup  | 閲覧者|ユーザー新規登録ページ  |
|/admin/home  |**管理者** |ホーム画面  |
|/admit/article/{id}  |**管理者** | 記事詳細ページ |
|/admit/edit/{id}   |**管理者**  |記事編集ページ |



## コントローラーディレクトリ
```
app
├── Http
│   ├── Controllers
│   │   ├── Admin
|   │   │   ├── AdminArticleController.php ・・・管理者画面での処理
│   │   │   ├── AuthController.php ・・・ユーザー認証の処理
│   │   │   └── UserController.php ・・・ユーザー登録処理
│   │   ├── ArticleController.php  ・・・閲覧者画面での処理
│   │   └── Controller.php
│   └── Requests
│       └── Admin
│           └── StoreUserRequest.php ・・・ログイン処理
```
## モデルディレクトリ
```
Models
├── Article.php ・・・閲覧者の記事データ
├── AdminArticle.php ・・・管理者の記事データ
└── User.php ・・・ユーザーデータ
```
## データベースディレクトリ
```
migrations
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2025_09_10_225307_create_articles_table.php ・・・記事投稿
│   └── 2025_09_12_181338_add_author_to_articles_table.php ・・・記事投稿追加分
```

## バリデーションディレクトリ
```
lang
└── ja
  ├── auth.php
  ├── pagination.php
  ├── passwords.php
  └── validation.php ・・・ 'attributes'追加

 app
├── Http
│   └── Requests
│       └── Admin
│           └── StoreUserRequest.php ・・・ユーザー新規登録取得
```


