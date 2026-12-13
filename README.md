# BookShelf

## アプリケーション概要

書籍の登録・閲覧・編集・削除や、レビューの投稿、お気に入り登録ができる書籍管理アプリケーションです。
ジャンル別の書籍閲覧や、レビューの平均評価によるランキング表示にも対応しています。

## 使用技術

- PHP 8.5
- Laravel 10.x
- Laravel Sail
- Laravel Fortify
- MySQL 8.4
- phpMyAdmin
- Docker
- Tailwind CSS
- Vite

## 環境構築

### 1. リポジトリのクローン

```bash
git clone https://github.com/Aya-i225/bookshelf-app.git
cd bookshelf-app
```

### 2. Composerの依存関係をインストール

Docker Desktopを起動した状態で実行してください。

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html -e COMPOSER_CACHE_DIR=/tmp/composer_cache laravelsail/php82-composer:latest composer install --ignore-platform-reqs
```

### 3. 環境変数の設定

```bash
cp .env.example .env
```

.envファイルのデータベース接続情報を以下のように設定してください。

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. Dockerコンテナの起動

```bash
./vendor/bin/sail up -d
```

### 5. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 6. マイグレーション・シーディング

```bash
./vendor/bin/sail artisan migrate --seed
```

### 7. フロントエンドのセットアップ

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

## アクセスURL

| 項目 | URL |
| --- | --- |
| 書籍一覧画面 | http://localhost/ |
| 会員登録画面 | http://localhost/register |
| ログイン画面 | http://localhost/login |
| phpMyAdmin | http://localhost:8080/ |

## テストアカウント

シーディング実行後、以下のアカウントでログインできます。

| ユーザー名 | メールアドレス | パスワード |
| --- | --- | --- |
| 山田太郎 | yamada@example.com | password |
| 鈴木花子 | suzuki@example.com | password |
| 田中一郎 | tanaka@example.com | password |
| 佐藤美咲 | sato@example.com | password |
| 高橋健太 | takahashi@example.com | password |

初期登録されている書籍の登録者は山田太郎です。

## 実装機能

### 認証機能

- 会員登録
- ログイン
- ログアウト

### 書籍管理機能

- 書籍一覧表示
- ページネーション（10件ずつ）
- 書籍詳細表示
- 書籍登録
- 書籍編集
- 書籍削除
- 書籍登録者による編集・削除の権限制御
- 複数ジャンルの登録

### レビュー機能

- レビュー一覧表示
- レビュー投稿
- レビュー編集・
- レビュー削除
- 5段階評価
- 平均評価の表示
- レビューへのいいね・解除


### お気に入り機能

- お気に入り登録
- お気に入り解除
- お気に入り一覧表示

### ジャンル管理機能

- ジャンル一覧表示
- ジャンル別書籍一覧表示
- ジャンル登録
- ジャンル編集
- ジャンル削除
- 書籍が紐づいているジャンルの削除制限

### ランキング機能

- 平均評価による書籍ランキングTOP10の表示

## ER図

![ER図](docs/er.png)

## 未実装機能

- 公開API
- 自動テスト
- 応用機能