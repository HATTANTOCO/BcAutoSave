# BcAutoSave for baserCMS 5

baserCMS 5系（CakePHP 5系ベース）の固定ページおよびブログ記事の登録・編集画面において、入力中のデータをブラウザの `localStorage` に定期的に自動保存し、誤操作やブラウザクラッシュ時に復元できるプラグインです。

本プラグインは、株式会社Nextat（Nextat Inc.）公開の baserCMS 3/4系向け「[AutoSave](https://github.com/NextatBCPlugins/AutoSave)」プラグインをベースに、baserCMS 5系のアーキテクチャ（PSR-4、Phinxマイグレーション、新しいエディタ環境）へ適合させるとともに、実用上の改善を加えたマイグレーション版です。

## 主な機能

- **対象画面ごとの自動保存ON/OFFと保存間隔の設定**
  - 管理画面の「自動保存プラグイン ＞ 設定」から、対象画面（ブログ新規追加・ブログ編集・固定ページ編集）ごとの有効/無効と、自動保存間隔（30秒〜300秒、10秒単位）を設定できます。
- **定期自動保存と復元確認**
  - 設定した間隔で入力中のフォームデータをブラウザの `localStorage` に自動保存し、保存せずにページを再読み込みした際は確認ダイアログから前回の入力内容を復元できます。
  - フォームの「保存」ボタン送信時には、保存済みの自動保存データを自動的にクリアします。

## baserCMS 5系マイグレートでの改善・追加点

- **差分検知によるスマートな自動保存**
  - 画面を開いた初期状態から変更がない場合は無駄な保存や復元確認を行わず、実際に入力内容が変更されたときのみ自動保存を実行します。
- **baserCMS 5 の主要エディタ環境へのマルチ対応**
  - **BurgerEditor（標準エディタ）との共存**：BurgerEditor 自身が持つ本文の自動復元機能と重複しないよう、BurgerEditor 管理領域を要素単位で自動判別して除外し、タイトル・ブログ概要欄・カテゴリ・公開設定などの項目をスマートに自動保存・復元します。
  - **復元確認ダイアログの1回統合**：BurgerEditor の本文と本文以外の項目（概要欄など）の両方を編集した場合でも確認ダイアログが二重に表示されないよう、BurgerEditor 側の確認ダイアログ（復元／破棄）に連動して一括処理します。
  - **CKEditor（CKEditor 3 / 4 / 5）対応**：エディタインスタンスの初期化待機および編集データの同期・復元に対応しています。
  - **Markdownエディタ（BcMdEditor / EasyMDE / CodeMirror 5）対応**：`.CodeMirror` インスタンスと `<textarea>` の双方向同期に対応しており、Markdown エディタ使用時でも本文を含めて正確に保存・復元します。
- **同梱ストレージライブラリの刷新**
  - 旧版（`store.min.js` v1.3系）に含まれる古いIE向けポリフィルや `eval` 処理を排した、モダンブラウザ向けビルド **`store.js` v2.0.12（`store.modern.min.js`）** へ刷新しました。
- **baserCMS 5 / PHP 8.2+ への完全適合**
  - PSR-4 名前空間（`BcAutoSave\`）、`BcAutoSavePlugin.php`、Phinx マイグレーション（`BaseMigration`）、CakePHP 5 名前付き引数、PHP 8.2+ の動的プロパティ非推奨警告の解消など、最新の実行環境に適合させています。

## 動作要件

- **CMS本体**: baserCMS 5.x 以上
- **PHP**: PHP 8.1 以上（PHP 8.2 / 8.3 対応）

## インストール方法

1. 本リポジトリをダウンロード（またはクローン）し、フォルダ名を `BcAutoSave` にします。
2. baserCMS 5 の `plugins/BcAutoSave/` ディレクトリに配置します。
3. baserCMS 管理画面の「プラグイン管理」を開き、「自動保存（BcAutoSave）」の「インストール（有効化）」を実行します。

## 使い方

1. 管理画面のメニュー「自動保存プラグイン ＞ 設定」を開きます。
2. 自動保存を有効にしたい画面（ブログ新規追加・ブログ編集・固定ページ編集）を「オン」にし、自動保存間隔（秒）を設定して保存します。
3. 対象の編集画面を開くと、編集フォームの右上に `【自動保存プラグイン】` のステータス表示が追加されます。
4. 入力内容を変更した状態で設定秒数が経過すると、自動的にブラウザへ保存され、`【自動保存プラグイン】データを保存しました @ YYYY/MM/DD HH:mm:ss` と表示されます。
5. 保存せずにページを再読み込みした場合、「自動保存データがあります。復元しますか？」の確認ダイアログが表示され、「OK」を選択すると前回の入力内容が復元されます。

## ディレクトリ構成

```text
plugins/BcAutoSave/
├── composer.json
├── config.php
├── VERSION.txt
├── LICENSE.md
├── README.md
├── config/
│   ├── setting.php
│   └── Migrations/
│       └── 20261221000000_CreateBcAutoSaveTables.php
├── src/
│   ├── BcAutoSavePlugin.php
│   ├── Controller/
│   │   └── Admin/
│   │       ├── BcAutoSaveAppController.php
│   │       └── AutoSaveConfigsController.php
│   ├── Event/
│   │   └── BcAutoSaveViewEventListener.php
│   └── Model/
│       ├── Entity/
│       │   ├── BcAutoSaveConfig.php
│       │   └── BcAutoSaveTarget.php
│       └── Table/
│           ├── BcAutoSaveConfigsTable.php
│           └── BcAutoSaveTargetsTable.php
├── templates/
│   └── Admin/
│       ├── AutoSaveConfigs/
│       │   └── edit.php
│       └── element/
│           └── script.php
└── webroot/
    ├── css/
    │   └── auto_save.css
    └── js/
        ├── auto_save.js
        ├── Nextat.BcPluginAutoSave.FormData.js
        └── vendor/
            └── store.modern.min.js
```

## ライセンス・クレジット

本プラグインは **MIT License** のもとで公開されています。

- **Original Plugin**: [NextatBCPlugins/AutoSave](https://github.com/NextatBCPlugins/AutoSave)
  - Copyright (c) 2014 - [Nextat Inc.](https://nextat.co.jp)
- **baserCMS 5 Migration & Enhancements**:
  - Copyright (c) [HATTANTOCO](https://hattantoco.com)
- **Bundled Library**:
  - `store.js` v2.0.12 (`store.modern.min.js`): Copyright (c) 2010-2017 [Marcus Westin (MIT License)](https://github.com/marcuswestin/store.js)
