<?php
/**
 * config.php
 *
 * BcAutoSaveプラグインの基本定義ファイル
 *
 * @package    BcAutoSave
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

return [
    'type' => 'Plugin',
    'title' => '自動保存',
    'description' => '固定ページ・ブログの登録・編集画面で入力中のデータを自動保存・復元する',
    'author' => 'Nextat Inc. / HATTANTOCO',
    'url' => 'https://hattantoco.com',
    'installMessage' => 'インストールしますか？',
    'adminLink' => [
        'prefix' => 'Admin',
        'plugin' => 'BcAutoSave',
        'controller' => 'AutoSaveConfigs',
        'action' => 'edit'
    ],
];
