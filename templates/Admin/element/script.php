<?php
/**
 * script.php
 *
 * 自動保存用スクリプト読み込みおよび初期化エレメント
 *
 * @package    BcAutoSave
 * @subpackage templates.Admin.element
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com/HATTANTOCO
 *
 * @var \BaserCore\View\BcAdminAppView $this
 * @var string $formId
 * @var array $configs
 */
echo $this->BcHtml->script([
    'BcAutoSave.vendor/store.modern.min',
    'BcAutoSave.Nextat.BcPluginAutoSave.FormData',
]);
?>
<script>
    $(function() {
        var config = {
            id: '<?php echo h($formId); ?>',
            interval: '<?php echo h($configs['interval'] ?? 30); ?>',
            prefix: 'BcPluginAutoSave',
            storage: store
        };

        var formData;
        try {
            formData = new Nextat.BcPluginAutoSave.FormData(config);
        } catch (e) {
            console.error('[BcAutoSave] init error:', e);
            return;
        }

        var initialized = false;
        var runInit = function() {
            if (initialized) {
                return;
            }
            initialized = true;
            formData.init();
        };

        // CKEditor 3/4 のインスタンスが無い場合は他エディタの初期化完了を待って開始
        if (typeof CKEDITOR === 'undefined' || Object.keys(CKEDITOR.instances || {}).length === 0) {
            setTimeout(runInit, 1000);
            return;
        }

        // CKEditor 3/4 のインスタンスがある場合は初期化完了を待つ
        var num_ready = 0;
        var instances = CKEDITOR.instances;
        var total = Object.keys(instances).length;

        for (var prop in instances) {
            if (Object.prototype.hasOwnProperty.call(instances, prop)) {
                var editor = instances[prop];
                if (editor.status === 'ready') {
                    num_ready++;
                } else {
                    editor.on('dataReady', function(event) {
                        event.removeListener();
                        num_ready++;
                        if (num_ready >= total) {
                            runInit();
                        }
                    });
                }
            }
        }

        if (num_ready >= total) {
            runInit();
        } else {
            setTimeout(runInit, 2000);
        }
    });
</script>
