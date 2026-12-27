<?php

declare(strict_types=1);

/**
 * Composer bootstrap guard — per-module copy for ksf_FA_Common.
 *
 * @since 1.0.11
 */

namespace ksfraser\FrontAccounting\Common\Utils;

$ksfModuleComposerDepsNamespace = __NAMESPACE__;
$ksfModuleComposerDepsClass = 'ComposerDependencies';
$ksfModuleComposerDepsSentinel = 'KSF_FA_COMPOSER_DEPENDENCIES_' . md5($ksfModuleComposerDepsNamespace);
$ksfModuleComposerDepsWasDeclared = class_exists($ksfModuleComposerDepsNamespace . '\\' . $ksfModuleComposerDepsClass, false);

if (!defined($ksfModuleComposerDepsSentinel) && !$ksfModuleComposerDepsWasDeclared) {
    define($ksfModuleComposerDepsSentinel, true);

    if ($ksfModuleComposerDepsNamespace === 'ksfraser\FrontAccounting\Common\Utils' && !defined('KSF_FA_COMMON_COMPOSER_DEPENDENCIES_DECLARED')) {
        define('KSF_FA_COMMON_COMPOSER_DEPENDENCIES_DECLARED', true);
    }

    final class ComposerDependencies
    {
        /**
         * Ensure Composer dependencies are installed for a module.
         *
         * @param string $moduleDir Absolute path to the module root directory
         * @param bool   $devMode   When true, installs without --no-dev so
         *                          require-dev (e.g. phpunit) is available.
         *                          When false (deploy), uses --no-dev to avoid
         *                          PHP 8+ transitive deps on a PHP 7.x container.
         * @return bool True if vendor/autoload.php exists after the call
         */
        public static function ensure(string $moduleDir, bool $devMode = false): bool
        {
            $autoloadPath = $moduleDir . '/vendor/autoload.php';
            if (file_exists($autoloadPath)) {
                return true;
            }

            $composerPath = $moduleDir . '/composer.json';
            if (!file_exists($composerPath)) {
                return false;
            }

            $cwd = getcwd();
            chdir($moduleDir);

            $devFlag = $devMode ? '' : '--no-dev';
            $output = [];
            $returnCode = 0;
            exec("composer install {$devFlag} --no-interaction --prefer-dist 2>&1", $output, $returnCode);
            chdir($cwd);

            if ($returnCode !== 0) {
                if (function_exists('hook_invoke_all')) {
                    $payload = [
                        'module' => 'ksf_FA_Common',
                        'level' => 'error',
                        'message' => 'composer install failed',
                        'context' => ['output' => implode("\n", $output)],
                    ];
                    hook_invoke_all('ksf_log', $payload);
                }
            }

            return file_exists($autoloadPath);
        }
    }
}
