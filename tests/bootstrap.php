<?php

/**
 * tests/bootstrap.php
 *
 * Registers the autoloader of the library for the test data. Expects the composer autoloader in $loader.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 */

use AppserverIo\Doppelgaenger\AutoLoader;
use AppserverIo\Doppelgaenger\Config;

$loader->addPsr4('AppserverIo\\Doppelgaenger\\', __DIR__);

// Load the test config file
$config = new Config();
$config->load(__DIR__ . '/Tests/Data/tests.conf.json');

// we should clear the cache directory from the result of former runs
$cacheDir = $config->getValue('cache/dir');
foreach (scandir($cacheDir) as $cachedFile) {
    // clean the files but do not delete the .gitignore file
    if ($cachedFile === '.gitignore' || $cachedFile === '.' || $cachedFile === '..') {
        continue;
    }

    unlink($cacheDir . DIRECTORY_SEPARATOR . $cachedFile);
}

// We have to register our autoLoader to put our proxies in place
$autoLoader = new AutoLoader($config);
$autoLoader->register();

// make the aspects known, load them explicitly as one of them can be the class that is being autoloaded right now
$autoLoader->loadClass('AppserverIo\Doppelgaenger\Tests\Data\Aspects\PointcutReferencingTestAspect');
$autoLoader->loadClass('AppserverIo\Doppelgaenger\Tests\Data\Aspects\MainAspectTestClass');
new \AppserverIo\Doppelgaenger\Tests\Data\Aspects\PointcutReferencingTestAspect();
new \AppserverIo\Doppelgaenger\Tests\Data\Aspects\MainAspectTestClass();

return $autoLoader;
