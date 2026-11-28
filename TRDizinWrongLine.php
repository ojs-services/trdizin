<?php

/**
 * @file plugins/importexport/trdizin/TRDizinWrongLine.php
 *
 * TRDizin JSON Export Plugin for OJS
 *
 * @class TRDizinExportPlugin
 * @ingroup plugins_importexport_trdizin
 *
 * @brief Placeholder that index.php loads instead of the plugin when this
 *  OJS 3.3 package sits in OJS 3.4 or later (wrong package uploaded, or OJS
 *  upgraded). It adds no hooks and exports nothing; the Import/Export list
 *  and its page say what to do. Its texts are inline: the locale files of
 *  this package use the OJS 3.3 folder names.
 */

class TRDizinExportPlugin extends \PKP\plugins\ImportExportPlugin {

	/** @var array language => [name, description] */
	const TEXTS = array(
		'en' => array(
			'TRDizin JSON Export: wrong package',
			'This copy of TRDizin JSON Export is the package for OJS 3.3 and does not run on this OJS version. Delete it under Settings > Website > Plugins, then upload trdizin-ojs3.5-<version>.tar.gz with "Upload A New Plugin". The settings stay.',
		),
		'tr' => array(
			'TRDizin JSON Dışa Aktarma: yanlış paket',
			'Bu TRDizin JSON Dışa Aktarma kopyası OJS 3.3 paketidir ve bu OJS sürümünde çalışmaz. Ayarlar > Web Sitesi > Eklentiler altında silin, ardından trdizin-ojs3.5-<sürüm>.tar.gz dosyasını "Yeni Bir Eklenti Yükle" ile yükleyin. Ayarlar korunur.',
		),
	);

	public function getName() {
		return 'TRDizinExportPlugin';
	}

	public function getDisplayName() {
		return $this->_text(0);
	}

	public function getDescription() {
		return $this->_text(1);
	}

	public function display($args, $request) {
		header('Content-Type: text/html; charset=utf-8');
		echo '<p>' . htmlspecialchars($this->_text(1), ENT_QUOTES, 'UTF-8') . '</p>';
		exit;
	}

	public function executeCLI($scriptName, &$args) {
		echo $this->_text(1) . "\n";
	}

	public function usage($scriptName) {
		echo $this->_text(1) . "\n";
	}

	private function _text($i) {
		// This file runs only on OJS 3.4+ (see index.php).
		try {
			$locale = (string) \PKP\facades\Locale::getLocale();
		} catch (\Throwable $e) {
			$locale = 'en';
		}
		$language = substr($locale, 0, 2);
		$texts = isset(self::TEXTS[$language]) ? self::TEXTS[$language] : self::TEXTS['en'];
		return $texts[$i];
	}
}
