<?php
/**
 * AutoSaveConfigsController.php
 *
 * 自動保存設定の管理画面コントローラー
 *
 * @package    BcAutoSave
 * @subpackage Controller.Admin
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
declare(strict_types=1);

namespace BcAutoSave\Controller\Admin;

use BcAutoSave\Model\Table\BcAutoSaveConfigsTable;
use BcAutoSave\Model\Table\BcAutoSaveTargetsTable;

/**
 * 自動保存コンフィグコントローラー
 */
class AutoSaveConfigsController extends BcAutoSaveAppController
{
    protected BcAutoSaveTargetsTable $BcAutoSaveTargets;
    protected BcAutoSaveConfigsTable $BcAutoSaveConfigs;

    public function initialize(): void
    {
        parent::initialize();
        $this->BcAutoSaveTargets = $this->fetchTable('BcAutoSave.BcAutoSaveTargets');
        $this->BcAutoSaveConfigs = $this->fetchTable('BcAutoSave.BcAutoSaveConfigs');
    }

    /**
     * [ADMIN] 設定処理
     *
     * @return \Cake\Http\Response|null|void
     */
    public function edit()
    {
        $this->setTitle('自動保存設定');

        $targets = $this->BcAutoSaveTargets->find()->all()->toArray();
        $configs = $this->BcAutoSaveConfigs->find()->all()->toArray();

        if ($this->getRequest()->is(['post', 'put'])) {
            $data = $this->getRequest()->getData();

            $targets = $this->BcAutoSaveTargets->patchEntities($targets, $data['BcAutoSaveTarget'] ?? []);
            $configs = $this->BcAutoSaveConfigs->patchEntities($configs, $data['BcAutoSaveConfig'] ?? []);

            if (
                $this->BcAutoSaveTargets->saveMany($targets) !== false &&
                $this->BcAutoSaveConfigs->saveMany($configs) !== false
            ) {
                $this->BcMessage->setSuccess('保存しました。');
                return $this->redirect(['action' => 'edit']);
            }

            $this->BcMessage->setError('エラーが発生しました。内容を確認してください。');
        }

        $this->set(compact('targets', 'configs'));
    }
}
