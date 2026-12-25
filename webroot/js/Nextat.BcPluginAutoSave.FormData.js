/**
 * Nextat.BcPluginAutoSave.FormData.js
 *
 * フォームデータの自動保存・復元制御クラス（BurgerEditor / CKEditor / CodeMirror対応）
 *
 * @package    BcAutoSave
 * @subpackage webroot.js
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @copyright  Copyright (c) 2026 HATTA, HATTANTOCO <https://hattantoco.com>
 * @author     Nextat Inc. <https://nextat.co.jp> (Original)
 * @author     HATTA <https://hattantoco.com> (baserCMS 5 Migration)
 * @license    MIT License
 * @link       https://github.com
 */
var Nextat;
(function (Nextat) {
    (function (BcPluginAutoSave) {
        var bgeConfirmResult = null;
        var origConfirm = window.confirm;
        var isConfirmHooked = true;

        window.confirm = function(message) {
            var res = origConfirm.call(window, message);
            if (isConfirmHooked) {
                bgeConfirmResult = res;
            }
            return res;
        };

        var restoreOrigConfirm = function() {
            if (isConfirmHooked) {
                window.confirm = origConfirm;
                isConfirmHooked = false;
            }
        };

        var FormData = (function () {
            /**
             * @param {Object} config
             */
            function FormData(config) {
                this.id = config.id;
                this.interval = config.interval * 1000 || 30000;
                this.form = this.id ? document.getElementById(this.id) : null;

                if (this.form === null) {
                    this.form = findTargetPostForm();
                }

                if (this.form === null) {
                    throw new Error('対象となるform要素が見つかりませんでした');
                }

                if (!this.form.getAttribute('id')) {
                    this.form.setAttribute('id', this.id || 'BcAutoSaveTargetForm');
                }
                this.id = this.form.getAttribute('id');

                this.logId = 'AutoSaveLog';
                this.logPrefix = '【自動保存プラグイン】';
                this.prefix = config.prefix;
                this.key = this.prefix + ':' + location.host + location.pathname;
                this.storage = config.storage;
                this.initialSnapshot = '';
            }

            /**
             * ページ内の POST フォームからメインの編集・登録フォームを特定する
             *
             * @returns {HTMLFormElement|null}
             */
            var findTargetPostForm = function() {
                var forms = Array.from(document.querySelectorAll('form[method="post"], form[method="POST"]'));
                var candidates = forms.filter(function(f) {
                    var action = f.getAttribute('action') || '';
                    if (action.indexOf('clear_cache') !== -1 || action.indexOf('/delete') !== -1) {
                        return false;
                    }
                    if (f.getAttribute('id') === 'PermissionAjaxAddForm') {
                        return false;
                    }
                    return true;
                });

                if (candidates.length === 0) {
                    return null;
                }

                var matched = candidates.find(function(f) {
                    var action = f.getAttribute('action') || '';
                    return action.indexOf(location.pathname) !== -1;
                });
                if (matched) {
                    return matched;
                }

                candidates.sort(function(a, b) {
                    return b.elements.length - a.elements.length;
                });
                return candidates[0];
            };

            /**
             * ステータスログを出力する
             *
             * @param {string} message
             */
            FormData.prototype.log = function(message) {
                if (this.$logArea) {
                    this.$logArea.html(this.logPrefix + message + ' @ ' + formatDate(new Date()));
                }
            };

            /**
             * ログ表示領域をフォーム直前に生成する
             */
            FormData.prototype.initLogArea = function() {
                var html = '<div id="' + this.logId + '" style="color:#666; text-align:right; margin-bottom:8px;">' + this.logPrefix + '</div>';
                this.$logArea = $(html);
                $(this.form).before(this.$logArea);
            };

            /**
             * 初期化・復元確認・定期保存の開始
             */
            FormData.prototype.init = function () {
                this.initLogArea();

                this.initialSnapshot = JSON.stringify(this.collectFormData());

                var _this = this;
                var finalizeInit = function() {
                    restoreOrigConfirm();

                    if (_this.isRestorable()) {
                        if (bgeConfirmResult === true) {
                            _this.restore();
                        } else if (bgeConfirmResult === false) {
                            _this.remove();
                        } else {
                            if (confirm('未保存の入力データがあります。復元しますか？\n（「キャンセル」を押すと未保存データは削除されます）')) {
                                _this.restore();
                            } else {
                                _this.remove();
                            }
                        }
                    }
                    _this.startSaving();
                };

                if (document.readyState === 'complete') {
                    setTimeout(finalizeInit, 100);
                } else {
                    window.addEventListener('load', function() {
                        setTimeout(finalizeInit, 100);
                    });
                }

                jQuery(this.form).on('submit', function() {
                    _this.stopSaving();
                    _this.remove();
                });
            };

            /**
             * 指定されたフィールド名に対応する要素が BurgerEditor に管理されているか判定する
             *
             * @param {string} name
             * @returns {boolean}
             */
            FormData.prototype.isBurgerEditorField = function(name) {
                if (typeof CKEDITOR !== 'undefined' && Object.keys(CKEDITOR.instances || {}).length > 0) {
                    return false;
                }

                var target = null;
                var elements = this.form.elements;
                for (var i = 0; i < elements.length; i++) {
                    if (elements[i].name === name) {
                        target = elements[i];
                        break;
                    }
                }
                if (!target) {
                    return false;
                }

                var container = target.closest('.bca-form-table__input, td, div') || target.parentElement;
                return Boolean(
                    (target.id && target.id.indexOf('bge-') !== -1) ||
                    (container && container.querySelector('[class*="bge-"], [id*="bge-"]'))
                );
            };

            /**
             * 各エディタの内容を textarea に同期して保存対象のフォームデータを収集する
             *
             * @returns {Array<Object>}
             */
            FormData.prototype.collectFormData = function() {
                if (typeof CKEDITOR !== 'undefined') {
                    for (var key in CKEDITOR.instances) {
                        if (Object.prototype.hasOwnProperty.call(CKEDITOR.instances, key)) {
                            CKEDITOR.instances[key].updateElement();
                        }
                    }
                }
                var ck5Editables = this.form.querySelectorAll('.ck-editor__editable');
                ck5Editables.forEach(function(editable) {
                    if (editable.ckeditorInstance && typeof editable.ckeditorInstance.updateSourceElement === 'function') {
                        editable.ckeditorInstance.updateSourceElement();
                    }
                });
                var cmElements = this.form.querySelectorAll('.CodeMirror');
                cmElements.forEach(function(cmEl) {
                    if (cmEl.CodeMirror && typeof cmEl.CodeMirror.save === 'function') {
                        cmEl.CodeMirror.save();
                    }
                });

                var raw = jQuery(this.form).serializeArray();
                var _this = this;
                return raw.filter(function(item) {
                    if (!item || !item.name) {
                        return false;
                    }
                    if (
                        item.name === '_method' ||
                        item.name === '_csrfToken' ||
                        item.name.indexOf('_Token') !== -1
                    ) {
                        return false;
                    }
                    if (_this.isBurgerEditorField(item.name)) {
                        return false;
                    }
                    return true;
                });
            };

            /**
             * 初期状態から差分がある場合のみストレージへ保存する
             */
            FormData.prototype.save = function () {
                try {
                    var currentData = this.collectFormData();
                    var currentSnapshot = JSON.stringify(currentData);

                    if (currentSnapshot === this.initialSnapshot) {
                        return;
                    }

                    this.data = currentData;
                    this.storage.set(this.key, this.data);
                    this.log('データを保存しました');
                } catch (e) {
                    console.error('[BcAutoSave] save error:', e);
                }
            };

            /**
             * ストレージ上の保存データを削除する
             */
            FormData.prototype.remove = function () {
                try {
                    this.storage.remove(this.key);
                    this.log('保存データを削除しました');
                } catch (e) {
                    console.error('[BcAutoSave] remove error:', e);
                }
            };

            /**
             * 復元可能なデータが存在するか判定する
             *
             * @returns {boolean}
             */
            FormData.prototype.isRestorable = function() {
                try {
                    var value = this.storage.get(this.key);
                    if (!value || value === 'undefined' || !Array.isArray(value) || value.length === 0) {
                        return false;
                    }
                    if (JSON.stringify(value) === this.initialSnapshot) {
                        this.storage.remove(this.key);
                        return false;
                    }
                    return true;
                } catch (e) {
                    console.error('[BcAutoSave] isRestorable error:', e);
                    return false;
                }
            };

            /**
             * ストレージの保存データをフォームに復元する
             *
             * @returns {boolean}
             */
            FormData.prototype.restore = function() {
                try {
                    var value = this.storage.get(this.key);
                    if (!value || value === 'undefined' || !Array.isArray(value)) {
                        return false;
                    }

                    this.data = value;
                    this.updateElements();
                    this.log('入力データを復元しました');
                    return true;
                } catch (e) {
                    console.error('[BcAutoSave] restore error:', e);
                    this.log('復元に失敗しました');
                    return false;
                }
            };

            /**
             * 保存データをもとに各フォーム要素の値を更新する
             */
            FormData.prototype.updateElements = function() {
                var elements = this.form.elements;

                for (var i = 0, size = this.data.length; i < size; i++) {
                    var item = this.data[i];
                    if (!item || !item.name) {
                        continue;
                    }
                    var name = item.name;
                    var value = item.value;

                    if (
                        name === '_method' ||
                        name === '_csrfToken' ||
                        name.indexOf('_Token') !== -1 ||
                        this.isBurgerEditorField(name)
                    ) {
                        continue;
                    }

                    for (var j = 0; j < elements.length; j++) {
                        var el = elements[j];
                        if (el.name !== name) {
                            continue;
                        }
                        if (el.type === 'hidden' || el.type === 'file' || el.type === 'submit' || el.type === 'button') {
                            continue;
                        }
                        try {
                            if (el.type === 'checkbox' || el.type === 'radio') {
                                el.checked = (el.value === value);
                            } else {
                                el.value = value;
                            }
                            if (el.type !== 'hidden') {
                                $(el).trigger('change');
                            }
                        } catch (elemErr) {
                            console.warn('[BcAutoSave] element update skipped:', name, elemErr);
                        }
                    }
                }

                this.updateEditor();
            };

            /**
             * 復元した textarea の内容を各リッチテキスト・Markdownエディタへ反映する
             */
            FormData.prototype.updateEditor = function() {
                if (typeof CKEDITOR !== 'undefined') {
                    var syncCkInstance = function(editor) {
                        if (!editor || !editor.element || !editor.element.$) {
                            return;
                        }
                        var val = editor.element.$.value;
                        editor.setData(val);
                        if (editor.name === 'DetailTmp' && document.querySelector('[name="detail"]')) {
                            document.querySelector('[name="detail"]').value = val;
                        }
                        if (editor.name === 'ContentsTmp' && document.querySelector('[name="contents"]')) {
                            document.querySelector('[name="contents"]').value = val;
                        }
                    };

                    for (var key in CKEDITOR.instances) {
                        if (Object.prototype.hasOwnProperty.call(CKEDITOR.instances, key)) {
                            try {
                                syncCkInstance(CKEDITOR.instances[key]);
                            } catch (e) {
                                console.warn('[BcAutoSave] CKEDITOR update error:', e);
                            }
                        }
                    }

                    CKEDITOR.on('instanceReady', function(evt) {
                        try {
                            setTimeout(function() {
                                syncCkInstance(evt.editor);
                            }, 100);
                        } catch (e) {
                            console.warn('[BcAutoSave] CKEDITOR instanceReady update error:', e);
                        }
                    });
                }

                var ck5Editables = this.form.querySelectorAll('.ck-editor__editable');
                ck5Editables.forEach(function(editable) {
                    try {
                        if (editable.ckeditorInstance && editable.ckeditorInstance.sourceElement) {
                            var val = editable.ckeditorInstance.sourceElement.value || '';
                            editable.ckeditorInstance.setData(val);
                        }
                    } catch (e) {
                        console.warn('[BcAutoSave] CKEditor 5 update error:', e);
                    }
                });

                var cmElements = this.form.querySelectorAll('.CodeMirror');
                cmElements.forEach(function(cmEl) {
                    try {
                        if (cmEl.CodeMirror && typeof cmEl.CodeMirror.getTextArea === 'function') {
                            var ta = cmEl.CodeMirror.getTextArea();
                            if (ta) {
                                cmEl.CodeMirror.setValue(ta.value || '');
                            }
                        }
                    } catch (e) {
                        console.warn('[BcAutoSave] CodeMirror update error:', e);
                    }
                });
            };

            /**
             * 定期自動保存タイマーを開始する
             */
            FormData.prototype.startSaving = function() {
                var _this = this;
                this.timeToken = setInterval(function () {
                    _this.save();
                }, this.interval);
            };

            /**
             * 定期自動保存タイマーを停止する
             */
            FormData.prototype.stopSaving = function () {
                if (typeof this.timeToken === 'number') {
                    clearInterval(this.timeToken);
                }
                this.timeToken = null;
            };

            return FormData;
        })();
        BcPluginAutoSave.FormData = FormData;

        /**
         * 日時を YYYY/MM/DD HH:mm:ss 形式にフォーマットする
         *
         * @param {Date} date
         * @returns {string}
         */
        var formatDate = function(date) {
            var y = date.getFullYear();
            var m = ('0' + (date.getMonth() + 1)).slice(-2);
            var d = ('0' + date.getDate()).slice(-2);
            var h = ('0' + date.getHours()).slice(-2);
            var i = ('0' + date.getMinutes()).slice(-2);
            var s = ('0' + date.getSeconds()).slice(-2);

            return y + '/' + m + '/' + d + ' ' + h + ':' + i + ':' + s;
        };

    })(Nextat.BcPluginAutoSave || (Nextat.BcPluginAutoSave = {}));
})(Nextat || (Nextat = {}));
