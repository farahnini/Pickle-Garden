<?php

declare(strict_types=1);

return [

    'enabled' => env('BOOST_ENABLED', true),

    'enforce_tests' => env('BOOST_ENFORCE_TESTS', false),

    'rules' => [
        'enabled' => env('BOOST_RULES_ENABLED', true),
        'scoped_guidelines' => env('BOOST_RULES_SCOPED_GUIDELINES', false),
    ],

    'guidelines' => [
        'exclude' => [],
    ],

    'skills' => [
        'exclude' => [],
    ],

    'executable_paths' => [
        'php' => env('BOOST_PHP_EXECUTABLE_PATH'),
        'composer' => env('BOOST_COMPOSER_EXECUTABLE_PATH'),
        'npm' => env('BOOST_NPM_EXECUTABLE_PATH'),
        'vendor_bin' => env('BOOST_VENDOR_BIN_EXECUTABLE_PATH'),
        'current_directory' => env('BOOST_CURRENT_DIRECTORY_EXECUTABLE_PATH'),
    ],

    'browser_logs_watcher' => env('BOOST_BROWSER_LOGS_WATCHER', true),

    'browser_log_levels' => explode(',', env('BOOST_BROWSER_LOG_LEVELS', 'error,warning,info,debug')),

];
