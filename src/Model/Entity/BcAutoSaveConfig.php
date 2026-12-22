<?php
/**
 * BcAutoSaveConfig.php
 *
 * 自動保存設定エンティティクラス
 *
 * @package    BcAutoSave
 * @subpackage Model.Entity
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 */
declare(strict_types=1);

namespace BcAutoSave\Model\Entity;

use Cake\ORM\Entity;

class BcAutoSaveConfig extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'value' => true,
        'created' => true,
        'modified' => true,
    ];
}
