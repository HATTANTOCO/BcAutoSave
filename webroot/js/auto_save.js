/**
 * auto_save.js
 *
 * 自動保存設定画面の保存間隔（秒）増減ボタン制御
 *
 * @package    BcAutoSave
 * @subpackage webroot.js
 * @copyright  Copyright 2014 - , Nextat Inc. <https://nextat.co.jp>
 * @author     Nextat Inc. <https://nextat.co.jp>
 * @license    MIT License
 */
$(function () {
	$("#countUp").on("click", function () {
		var val = parseInt($("#countval").val(), 10);
		if (val < 300) {
			$("#countval").val(val + 10);
		}
	});
	$("#countDown").on("click", function () {
		var val = parseInt($("#countval").val(), 10);
		if (val > 30) {
			$("#countval").val(val - 10);
		}
	});
});
