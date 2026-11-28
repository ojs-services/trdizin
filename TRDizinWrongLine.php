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
 *  OJS 3.5 package sits in OJS 3.3 (wrong package uploaded). It is written
 *  for OJS 3.3 and PHP 7.4, adds no hooks and exports nothing; the
 *  Import/Export list and its page say what to do. Its texts are inline:
 *  the locale files of this package use the OJS 3.5 folder names.
 *
 *  OJS 3.3 "Upgrade" looks only at the version number, so this package
 *  leaves a 3.5.0.x row in the versions table, and the OJS 3.3 package
 *  (3.3.0.x) could then never be installed again ("Downgrades are not
 *  supported"). On its first request the placeholder deletes this
 *  product's rows of the other lines and makes the newest OJS 3.3 row
 *  current again (or records 1.0.0.0 when there is none). Every query is
 *  limited to product_type plugins.importexport and product trdizin.
 */

if (!class_exists('ImportExportPlugin', false)) {
	require_once BASE_SYS_DIR . '/lib/pkp/classes/plugins/ImportExportPlugin.inc.php'; // tara-yoksay: P04
}

class TRDizinExportPlugin extends ImportExportPlugin {

	/** @var array language => [name, description] */
	const TEXTS = array(
		'en' => array(
			'TRDizin JSON Export: wrong package',
			'This copy of TRDizin JSON Export is the package for OJS 3.5 and does not run on OJS 3.3. Delete it under Settings > Website > Plugins, then upload trdizin-ojs3.3-<version>.tar.gz with "Upload A New Plugin". The settings stay.',
		),
		'tr' => array(
			'TRDizin JSON Dışa Aktarma: yanlış paket',
			'Bu TRDizin JSON Dışa Aktarma kopyası OJS 3.5 paketidir ve OJS 3.3\'te çalışmaz. Ayarlar > Web Sitesi > Eklentiler altında silin, ardından trdizin-ojs3.3-<sürüm>.tar.gz dosyasını "Yeni Bir Eklenti Yükle" ile yükleyin. Ayarlar korunur.',
		),
	);

	/**
	 * @copydoc Plugin::register()
	 */
	public function register($category, $path, $mainContextId = null) {
		$success = parent::register($category, $path, $mainContextId);
		if ($success) {
			$this->restoreVersionRecord();
		}
		return $success;
	}

	public function getName() {
		return 'TRDizinExportPlugin';
	}

	public function getDisplayName() {
		return $this->_text(0);
	}

	public function getDescription() {
		return $this->_text(1);
	}

	public function getCanEnable() {
		return false;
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

	/**
	 * A row belongs to another line when it is not an OJS 3.3 line version:
	 * 3.4.x and later (this package's 3.5.0.x) and the old 2.0.0.0 OJS 3.5
	 * package. OJS 3.3 line versions: 1.x (old numbering) and 3.3.0.x.
	 */
	private function restoreVersionRecord() {
		$type = 'plugins.importexport';
		$product = 'trdizin';
		$otherLines = '(major = 2 OR major > 3 OR (major = 3 AND minor >= 4))';
		try {
			$versionDao = DAORegistry::getDAO('VersionDAO');
			$current = $versionDao->getCurrentVersion($type, $product, true);
			if (!$current) {
				return;
			}
			$major = (int) $current->getMajor();
			$minor = (int) $current->getMinor();
			if (!($major == 2 || $major > 3 || ($major == 3 && $minor >= 4))) {
				return; // current row is an OJS 3.3 line version: nothing to do
			}
			$versionDao->update(
				'DELETE FROM versions WHERE product_type = ? AND product = ? AND ' . $otherLines,
				array($type, $product)
			);
			$history = $versionDao->getVersionHistory($type, $product); // date_installed DESC
			$previous = array_shift($history);
			if ($previous) {
				$versionDao->update(
					'UPDATE versions SET current = 1 WHERE product_type = ? AND product = ? AND major = ? AND minor = ? AND revision = ? AND build = ?',
					array($type, $product, $previous->getMajor(), $previous->getMinor(), $previous->getRevision(), $previous->getBuild())
				);
			} else {
				import('lib.pkp.classes.site.Version'); // tara-yoksay: P04
				$versionDao->insertVersion(new Version(
					1, 0, 0, 0, Core::getCurrentDate(), 1, $type, $product,
					$current->getProductClassName(), $current->getLazyLoad(), $current->getSitewide()
				), true);
			}
		} catch (\Throwable $e) {
			error_log('trdizin (wrong package): could not restore the version record: ' . $e->getMessage());
		}
	}

	private function _text($i) {
		$locale = class_exists('AppLocale', false) ? (string) call_user_func(array('AppLocale', 'getLocale')) : 'en';
		$language = substr($locale, 0, 2);
		$texts = isset(self::TEXTS[$language]) ? self::TEXTS[$language] : self::TEXTS['en'];
		return $texts[$i];
	}
}
