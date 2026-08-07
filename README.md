# COACHTECH お問い合わせフォーム

## 概要

商品購入の際のお問い合わせサイト  
下記の機能・ページを実装

- お問い合わせフォーム入力ページ
- お問い合わせフォーム確認ページ
- サンクスページ
- 管理者登録画面
- ログイン画面
- 管理者画面（一覧）
- タグ編集ページ
- お問い合わせ詳細ページ

## ER図

![ER図](ER.draw.png)

## 環境構築

```
1. リポジトリをクローン
   git clone git@github.com:aki-sky/contact-form-app.git

2. .envファイルの準備
   cp .env.example .env

.envファイルの設定を下記に変更
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password

3. パッケージのインストール

   docker run --rm \
   -u "$(id -u):$(id -g)" \
   -v "$(pwd):/var/www/html" \
   -w /var/www/html \
   laravelsail/php82-composer:latest \
   composer install

4. Laravel Sailの起動
   ./vendor/bin/sail up -d

5. アプリケーションキーの作成
   sail artisan key:generate

6. データベースのマイグレーションとシーディング
   sail artisan migrate:fresh --seed

7. フロントエンドのビルド
   sail npm install
   sail npm run dev
```

## 使用技術

- Laravel 10.x
- MySQL 8.0
- Docker
- PHP 8.2
- phpMyAdmin
- Nginx
- Vite,
- Tailwind CSS ^3.4.0
- Laravel Sail

## APIエンドポイント一覧

| メソッド | パス                       | 概要                                           |
| -------- | -------------------------- | ---------------------------------------------- |
| GET      | /api/v1/contacts           | お問い合わせ一覧（検索・ページネーション付き） |
| GET      | /api/v1/contacts/{contact} | お問い合わせ詳細（カテゴリ・タグ含む）         |
| POST     | /api/v1/contacts           | お問い合わせ新規作成                           |
| PUT      | /api/v1/contacts/{contact} | お問い合わせ更新                               |
| DELETE   | /api/v1/contacts/{contact} | お問い合わせ削除                               |

## 開発環境URL

http://localhost

## 作成者

松本旺子
