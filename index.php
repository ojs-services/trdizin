<?php

/**
 * @defgroup plugins_importexport_trdizin TRDizin Export Plugin
 */

/**
 * @file plugins/importexport/trdizin/index.php
 *
 * TRDizin JSON Export Plugin for OJS
 *
 * @ingroup plugins_importexport_trdizin
 * @brief Wrapper for TRDizin JSON export plugin.
 *
 * This is the package for OJS 3.5. On OJS 3.3 a placeholder loads instead,
 * which says that the other package is needed and repairs the version
 * record (see TRDizinWrongLine.php).
 */

/*
 * OJS 3.4+ is recognised by PKP\core\PKPApplication, which it loads while
 * booting, before any plugin; OJS 3.3 has no such class. The second argument
 * false keeps class_exists() away from the autoloaders on OJS 3.3.
 */
if (!class_exists('PKP\core\PKPApplication', false)) {
	require_once __DIR__ . '/TRDizinWrongLine.php';
	return new TRDizinExportPlugin();
}

return new \APP\plugins\importexport\trdizin\TRDizinExportPlugin();
