<?php
use xPDO\Transport\xPDOTransport;

// Package 1.0.0 shipped these files, and MODX does not delete files that a newer package drops.
if (in_array($options[xPDOTransport::PACKAGE_ACTION], [xPDOTransport::ACTION_INSTALL, xPDOTransport::ACTION_UPGRADE], true)) {
    foreach ([MODX_ASSETS_PATH . 'components/llmsforge/setup.php', MODX_CORE_PATH . 'components/llmsforge/src/Documents.php.b64'] as $file) {
        if (is_file($file) && !unlink($file)) { $transport->xpdo->log(\xPDO\xPDO::LOG_LEVEL_WARN, '[LLMSForge] Delete this obsolete file manually: ' . $file); }
    }
}
return true;
