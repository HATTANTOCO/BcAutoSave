<?php
/**
 * BcAutoSaveTargetsTable.php
 *
 * 自動保存対象画面テーブルクラス
 *
 * @package    BcAutoSave
 * @subpackage Model.Table
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
declare(strict_types=1);

namespace BcAutoSave\Model\Table;

use Cake\Http\ServerRequest;
use Cake\ORM\Table;

class BcAutoSaveTargetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('bc_auto_save_targets');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    /**
     * $requestと合致しstatusが有効なレコードのデータを配列で返す
     *
     * @param ServerRequest $request
     * @return array
     */
    public function getRequested(ServerRequest $request): array
    {
        $conditions = [
            'controller' => $request->getParam('controller'),
            'action' => $request->getParam('action'),
            'status' => 1,
        ];

        $plugin = $request->getParam('plugin');
        if (!empty($plugin)) {
            $conditions['plugin'] = $plugin;
        }

        return $this->find()
            ->where($conditions)
            ->all()
            ->toArray();
    }

    /**
     * $requestに対し自動保存が有効かどうかを返す
     *
     * @param ServerRequest $request
     * @return bool
     */
    public function isEnabledOn(ServerRequest $request): bool
    {
        $results = $this->getRequested($request);
        return !empty($results);
    }
}

