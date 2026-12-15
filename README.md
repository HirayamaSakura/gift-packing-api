# プレゼント梱包工場管理API

## 1. プロジェクト概要

プレゼント梱包工場の作業を管理するためのWeb APIです。

ユーザーごとの梱包作業を記録し、梱包したプレゼントの種類や作業履歴、梱包総数を管理します。

PHPとMariaDB（MySQL互換DB）を使用して開発しました。
また、開発時にはChatGPTを補助として活用しました。

## 2. 制作目的

プレゼント梱包工場での作業を想定し、誰がどの種類のプレゼントを梱包したのかを記録・管理できるようにすることを目的としています。

梱包履歴とユーザーごとの梱包総数を管理することで、作業状況を確認できるAPIを目指しました。

## 3. 使用技術

| 技術 | 用途 |
|---|---|
| PHP 8.2 | APIの実装 |
| MariaDB（MySQL互換DB） | データベース管理 |
| PDO | データベース接続・SQL実行 |
| XAMPP | ローカル開発環境 |
| Visual Studio Code | コード編集 |
| REST Client | APIの動作確認 |
| GitHub | ソースコードの公開・管理 |

## 4. ファイル構成

```text
theme_c/
├── .gitignore
├── README.md
├── api/
│   ├── db_config.php（GitHub非公開）
│   ├── db_config.example.php
│   ├── db_connect.php
│   ├── get_gift_types.php
│   ├── get_packing_history.php
│   ├── complete_packing.php
│   └── test_post.html
├── sql/
│   └── game_gift.sql
└── test_complete_packing.http
```

※ `db_config.php` はデータベース接続情報を含むため、GitHubには公開しません。

## 5. データベース設計

データベース名：`game_gift_db`

| テーブル名 | 役割 |
|---|---|
| users | ユーザー情報と梱包総数を管理 |
| gift_types | プレゼントの種類を管理 |
| packing_records | 梱包履歴を管理 |

### 各テーブルのカラム構成

| テーブル名 | カラム名 | データ型 | 説明 |
|---|---|---|---|
| users | id | INT | ユーザーID（主キー） |
| users | name | VARCHAR(100) | ユーザー名 |
| users | total_packed | INT | 梱包総数 |
| gift_types | id | INT | プレゼント種類ID（主キー） |
| gift_types | name | VARCHAR(100) | プレゼント種類名 |
| packing_records | id | INT | 梱包履歴ID（主キー） |
| packing_records | user_id | INT | ユーザーID（外部キー） |
| packing_records | gift_type_id | INT | プレゼント種類ID（外部キー） |
| packing_records | packed_at | DATETIME | 梱包日時 |

### テーブル設計の工夫

- 主キーにはAUTO_INCREMENTを設定し、IDを自動採番します。
- プレゼント種類名にはUNIQUE制約を設定し、重複登録を防ぎます。
- 外部キーによってテーブル間の関連性を管理します。
- ON DELETE RESTRICTによって、関連する梱包履歴があるデータの削除を防ぎます。
- 梱包日時にはDEFAULT CURRENT_TIMESTAMPを設定し、登録時に日時を自動記録します。
### テーブル間の関係

- `users.id` と `packing_records.user_id` を外部キーで関連付けています。
- `gift_types.id` と `packing_records.gift_type_id` を外部キーで関連付けています。
- 外部キーには `ON DELETE RESTRICT` を設定しています。

### 主な制約

- PRIMARY KEY
- AUTO_INCREMENT
- UNIQUE
- NOT NULL
- FOREIGN KEY

### 梱包総数の管理

`users.total_packed` には、ユーザーごとの梱包総数を保存します。

梱包完了時には、梱包履歴の登録と梱包総数の更新をトランザクションで処理します。

## 6. API仕様

本システムでは、以下の3つのAPIを実装しています。

### 6-1. プレゼント種類取得API

- ファイル名：`get_gift_types.php`
- HTTPメソッド：GET
- URL：`/php/theme_c/api/get_gift_types.php`
- 処理内容：登録されているプレゼントの種類をID順に取得します。
- レスポンス：プレゼントのIDと名前をJSON形式で返します。

### 6-2. 梱包履歴取得API

- ファイル名：`get_packing_history.php`
- HTTPメソッド：GET
- URL：`/php/theme_c/api/get_packing_history.php`
- 処理内容：ユーザー名、プレゼント名、梱包日時を取得します。新しい履歴から順番に表示します。
- レスポンス：梱包履歴をJSON形式で返します。

### 6-3. 梱包完了API

- ファイル名：`complete_packing.php`
- HTTPメソッド：POST
- URL：`/php/theme_c/api/complete_packing.php`
- 送信形式：`application/x-www-form-urlencoded`
- 送信データ：
  - `user_id`：ユーザーID
  - `gift_type_id`：プレゼント種類ID
- 処理内容：入力値と対象データの存在を確認し、梱包履歴を登録します。同時にユーザーの梱包総数を1増やします。
- 成功時：HTTP 200
- 入力不正時：HTTP 400
- 対象データが存在しない場合：HTTP 404
- サーバーエラー時：HTTP 500

### POST APIの送信例

REST Clientを使用する場合、以下のように送信できます。

```http
POST http://localhost/php/theme_c/api/complete_packing.php
Content-Type: application/x-www-form-urlencoded

user_id=1&gift_type_id=2
```

上記の例では、ユーザーIDが1のユーザーが、プレゼント種類IDが2のプレゼントを梱包したことを記録します。

送信が成功すると、梱包履歴が1件追加され、対象ユーザーの梱包総数が1増加します。

### レスポンス例

成功時：

```json
{
  "success": true,
  "message": "梱包が完了しました"
}
```

エラー時：

```json
{
  "error": "入力値が正しくありません"
}
```

## 7. セキュリティ対策

本APIでは、以下のセキュリティ対策を実装しています。

- **プリペアドステートメント**：SQLの実行時にプレースホルダを使用し、SQLインジェクションを防止します。
- **入力値チェック**：POSTデータの存在、配列入力、整数形式、0以下の値を確認し、不正な入力を拒否します。
- **対象データの存在確認**：ユーザーとプレゼント種類がデータベースに存在するか確認します。
- **トランザクション処理**：梱包履歴の登録と梱包総数の更新を一つの処理として扱い、失敗時にはロールバックします。
- **例外処理**：データベース処理で発生した例外を捕捉し、エラーログに記録します。
- **エラー情報の制限**：利用者には内部のエラー情報を直接表示せず、一般的なエラーメッセージを返します。

## 8. セットアップ方法

### 1. 開発環境

- XAMPP
- PHP 8.2
- MariaDB（MySQL互換DB）

### 2. データベースの作成・SQLインポート

1. XAMPPのコントロールパネルからApacheとMySQL（MariaDB）を起動します。
2. ブラウザでphpMyAdmin（`http://localhost/phpmyadmin/`）を開きます。
3. データベース `game_gift_db` を作成します。
4. 作成した `game_gift_db` を選択します。
5. 「インポート」タブを開きます。
6. 「ファイルを選択」から `sql/game_gift.sql` を指定します。
7. 画面下部の「インポート」または「実行」をクリックします。
8. インポートが完了したら、以下の3つのテーブルが作成されていることを確認します。
   - `users`
   - `gift_types`
   - `packing_records`

※ 文字コードはUTF-8（utf8mb4）を使用します。

### 3. ファイルの配置

プロジェクトを以下の場所に配置します。

```text
C:\xampp\htdocs\php\theme_c\
```

### 4. データベース接続設定

1. `api/db_config.example.php` を参考にして、`api/db_config.php` を作成します。
2. db_config.php に、自分のMariaDB環境に合わせたデータベース名・ユーザー名・パスワードを設定します。
3. `db_connect.php` が `db_config.php` を読み込み、PDOを使用してデータベースに接続します。

※ `db_config.php` には接続情報が含まれるため、GitHubには公開しません。

### 5. APIへのアクセス

ブラウザから以下のURLにアクセスして動作を確認できます。

- `http://localhost/php/theme_c/api/get_gift_types.php`
- `http://localhost/php/theme_c/api/get_packing_history.php`

POST APIはREST Clientなどを使用して確認します。

## 9. 動作確認結果

以下のテストを実施し、正常に動作することを確認しました。

### GET API

| API | 確認内容 | 結果 |
|---|---|---|
| get_gift_types.php | プレゼント種類3件の取得 | 成功 |
| get_packing_history.php | 梱包履歴の取得 | 成功 |

### POST API（正常系）

| テスト内容 | 期待結果 | 結果 |
|---|---|---|
| 正しいユーザーIDとプレゼント種類IDを送信 | 梱包完了 | 成功 |
| 梱包履歴の登録 | 履歴が1件追加される | 成功 |
| 梱包総数の更新 | total_packedが1増える | 成功 |


### POST API（異常系）

| テスト内容 | 期待HTTPステータス | 結果 |
|---|---|---|
| 存在しないユーザーID | 404 | 成功 |
| 存在しないプレゼント種類ID | 404 | 成功 |
| 空文字入力 | 400 | 成功 |
| 配列入力 | 400 | 成功 |
| user_id項目の省略 | 400 | 成功 |
| 不正な文字列入力 | 400 | 成功 |
| 0の入力 | 400 | 成功 |
| 負数の入力 | 400 | 成功 |

### データベース整合性

梱包完了APIの実行後、phpMyAdminを使用して以下を確認しました。

- 三田（ユーザーID：1）について、usersテーブルのtotal_packedとpacking_recordsテーブルの履歴件数が一致すること。
- 三田（ユーザーID：1）の梱包総数が8であること。
- 三田（ユーザーID：1）の梱包履歴が8件登録されていること。
- 梱包履歴の登録と梱包総数の更新が正常に行われること。

## 10. 開発時のAI活用

本制作では、ChatGPTを開発の補助として活用しました。

主な活用内容は以下のとおりです。

- PHPやPDOの基本的な使い方の確認
- エラーの原因調査と解決方法の検討
- APIの入力値チェックやセキュリティ対策の学習
- SQLやデータベース設計に関する理解の補助
- READMEや技術説明の整理

AIが提示したコードや解決方法をそのまま使用するのではなく、内容を確認しながら実装・修正を行いました。

開発を通して、PHP、MariaDB、PDO、APIの仕組みについて理解を深めることを意識しました。