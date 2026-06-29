# validation-app-practice

## 概要
COACHTECH 教材 Tutorial 9-6「バリデーション ハンズオン演習」で作成した成果物です。
ユーザー登録フォームで入力値に問題がある場合にエラーを表示する画面を作成しました。

## 使用技術
- PHP 8.5.7
- Laravel 10.50.2
- FormRequest / バリデーションルール
- Blade テンプレート

## 学んだこと
- $request->validate() を使ったバリデーションルール（required, email, unique, min）の指定方法
- エラーメッセージの日本語化と、フィールド毎のカスタマイズ
- Blade での @error ディレクティブ

## 動作確認
- http://localhost/registerにアクセスし、完成イメージと同様の画面が表示されるか確認
- 全てのエラーメッセージが表示されるか動作を確認
