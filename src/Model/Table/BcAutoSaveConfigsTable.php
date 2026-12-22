<?php
/**
 * BcAutoSaveConfigsTable.php
 *
 * 自動保存設定テーブルクラス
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

use Cake\ORM\Table;

class BcAutoSaveConfigsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('bc_auto_save_configs');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    /**
     * 全設定データを連想配列で返す
     *
     * @return array
     */
    public function getAllByHash(): array
    {
        return $this->find('list', keyField: 'name', valueField: 'value')->toArray();
    }
}
