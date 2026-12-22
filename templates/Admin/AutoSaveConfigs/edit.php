<?php
/**
 * edit.php
 *
 * 自動保存設定画面テンプレート
 *
 * @package    BcAutoSave
 * @subpackage templates.Admin.AutoSaveConfigs
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 *
 * @var \BaserCore\View\BcAdminAppView $this
 * @var array<\BcAutoSave\Model\Entity\BcAutoSaveTarget> $targets
 * @var array<\BcAutoSave\Model\Entity\BcAutoSaveConfig> $configs
 */
$this->BcBaser->js('BcAutoSave.auto_save');
$this->BcBaser->css('BcAutoSave.auto_save', false);
$statuses = [0 => 'オフ', 1 => 'オン'];
?>

<h2 class="bca-main__heading" data-bca-heading-size="lg">基本項目</h2>

<?php echo $this->BcAdminForm->create(null); ?>

<section class="bca-section">
    <table class="form-table bca-form-table">
        <?php foreach ($targets as $i => $target): ?>
            <tr>
                <th class="col-head bca-form-table__label">
                    <?php echo h($target->name); ?>
                </th>
                <td class="col-input bca-form-table__input">
                    <?php echo $this->BcAdminForm->control("BcAutoSaveTarget.{$i}.id", [
                        'type' => 'hidden',
                        'value' => $target->id,
                    ]); ?>
                    <?php echo $this->BcAdminForm->control("BcAutoSaveTarget.{$i}.status", [
                        'type' => 'select',
                        'options' => $statuses,
                        'value' => $target->status,
                    ]); ?>
                    <i class="bca-icon--question-circle btn help bca-help"></i>
                    <div class="helptext bca-helptext">自動保存の有効無効が保存できます。</div>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th class="col-head bca-form-table__label">自動保存間隔(秒)</th>
            <td class="col-input bca-form-table__input">
                <button id="countDown" type="button" class="bca-btn">&lt;</button>
                <?php echo $this->BcAdminForm->control('BcAutoSaveConfig.0.id', [
                    'type' => 'hidden',
                    'value' => $configs[0]->id ?? 1,
                ]); ?>
                <?php echo $this->BcAdminForm->control('BcAutoSaveConfig.0.value', [
                    'type' => 'text',
                    'id' => 'countval',
                    'readonly' => 'readonly',
                    'value' => $configs[0]->value ?? '30',
                ]); ?>
                <button id="countUp" type="button" class="bca-btn">&gt;</button>
                <i class="bca-icon--question-circle btn help bca-help"></i>
                <div class="helptext bca-helptext">
                    <ul>
                        <li>自動保存の間隔が保存できます。</li>
                        <li>保存間隔は30秒から300秒です。</li>
                    </ul>
                </div>
            </td>
        </tr>
    </table>
</section>

<div class="submit bca-actions">
    <div class="bca-actions__main">
        <?php echo $this->BcAdminForm->button('保存', [
            'div' => false,
            'class' => 'button bca-btn bca-actions__item',
            'data-bca-btn-type' => 'save',
            'data-bca-btn-size' => 'lg',
            'data-bca-btn-width' => 'lg',
            'id' => 'BtnSave',
        ]); ?>
    </div>
</div>

<?php echo $this->BcAdminForm->end(); ?>
