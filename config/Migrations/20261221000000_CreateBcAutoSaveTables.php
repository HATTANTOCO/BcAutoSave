<?php
/**
 * 20261221000000_CreateBcAutoSaveTables.php
 *
 * 自動保存設定・対象画面テーブルの作成および初期データ投入マイグレーション
 *
 * @package    BcAutoSave
 * @subpackage Migrations
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateBcAutoSaveTables extends BaseMigration
{
    public function up(): void
    {
        // bc_auto_save_configs テーブル
        $configsTable = $this->table('bc_auto_save_configs', [
            'collation' => 'utf8mb4_general_ci',
        ]);
        $configsTable
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('value', 'text', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->create();

        // bc_auto_save_targets テーブル
        $targetsTable = $this->table('bc_auto_save_targets', [
            'collation' => 'utf8mb4_general_ci',
        ]);
        $targetsTable
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('status', 'integer', [
                'default' => null,
                'limit' => 2,
                'null' => true,
            ])
            ->addColumn('plugin', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('controller', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('action', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('form_id', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->create();

        // 初期データ投入
        $now = date('Y-m-d H:i:s');
        $configsTable->insert([
            [
                'name' => 'interval',
                'value' => '30',
                'created' => $now,
                'modified' => $now,
            ],
        ])->saveData();

        $targetsTable->insert([
            [
                'name' => 'ブログ新規追加',
                'status' => 1,
                'plugin' => 'BcBlog',
                'controller' => 'BlogPosts',
                'action' => 'add',
                'form_id' => 'BlogPostAdminAddForm',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'name' => 'ブログ編集',
                'status' => 1,
                'plugin' => 'BcBlog',
                'controller' => 'BlogPosts',
                'action' => 'edit',
                'form_id' => 'BlogPostAdminEditForm',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'name' => '固定ページ編集',
                'status' => 1,
                'plugin' => 'BaserCore',
                'controller' => 'Pages',
                'action' => 'edit',
                'form_id' => 'PageAdminEditForm',
                'created' => $now,
                'modified' => $now,
            ],
        ])->saveData();
    }

    public function down(): void
    {
        $this->table('bc_auto_save_configs')->drop()->save();
        $this->table('bc_auto_save_targets')->drop()->save();
    }
}
