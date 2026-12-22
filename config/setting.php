<?php
/**
 * setting.php
 *
 * 自動保存プラグインの管理画面システムナビ設定
 *
 * @package    BcAutoSave
 * @subpackage config
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */

return [
    'BcApp' => [
        'adminNavi' => [
            'BcAutoSave' => [
                'name' => '自動保存プラグイン',
                'contents' => [
                    [
                        'name' => '設定',
                        'url' => [
                            'prefix' => 'Admin',
                            'plugin' => 'BcAutoSave',
                            'controller' => 'AutoSaveConfigs',
                            'action' => 'edit'
                        ]
                    ]
                ]
            ]
        ]
    ]
];
