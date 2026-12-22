<?php
/**
 * BcAutoSaveViewEventListener.php
 *
 * 管理画面ビュー描画時に自動保存用スクリプトを読み込むイベントリスナー
 *
 * @package    BcAutoSave
 * @subpackage Event
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
declare(strict_types=1);

namespace BcAutoSave\Event;

use BaserCore\Event\BcViewEventListener;
use BaserCore\Utility\BcUtil;
use Cake\Core\Plugin;
use Cake\Event\EventInterface;
use Cake\ORM\TableRegistry;
use Throwable;

/**
 * BcAutoSaveビューイベントリスナー
 */
class BcAutoSaveViewEventListener extends BcViewEventListener
{
    /**
     * 登録イベント
     *
     * @var array
     */
    public $events = [
        'beforeLayout',
    ];

    /**
     * beforeLayout
     *
     * @param EventInterface $event
     * @return void
     */
    public function beforeLayout(EventInterface $event): void
    {
        /** @var \BaserCore\View\BcAdminAppView $View */
        $View = $event->getSubject();
        $request = $View->getRequest();

        // 管理画面でなければ何もしない
        if (!BcUtil::isAdminSystem()) {
            return;
        }

        // プラグインが未有効化の場合は何もしない
        if (!Plugin::isLoaded('BcAutoSave')) {
            return;
        }

        try {
            // 現在のページが自動保存オンに設定されているかチェック
            /** @var \BcAutoSave\Model\Table\BcAutoSaveTargetsTable $BcAutoSaveTargets */
            $BcAutoSaveTargets = TableRegistry::getTableLocator()->get('BcAutoSave.BcAutoSaveTargets');
            $autoSaveTarget = $BcAutoSaveTargets->getRequested($request);
            if (empty($autoSaveTarget)) {
                return;
            }

            // プラグインの設定を連想配列で取得
            /** @var \BcAutoSave\Model\Table\BcAutoSaveConfigsTable $BcAutoSaveConfigs */
            $BcAutoSaveConfigs = TableRegistry::getTableLocator()->get('BcAutoSave.BcAutoSaveConfigs');
            $configs = $BcAutoSaveConfigs->getAllByHash();

            // templates/Admin/element/script.php の内容を script ブロックに追加
            $script = $View->element('BcAutoSave.script', [
                'formId' => $autoSaveTarget[0]->form_id,
                'configs' => $configs,
            ]);

            $View->append('script', $script);
        } catch (Throwable $e) {
            // マイグレーション未実行（テーブル未作成）時などは安全にスキップ
            return;
        }
    }
}
