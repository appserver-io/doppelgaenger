<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Functional\Parser\InterfaceParserTest
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @author    Bernhard Wick <bw@appserver.io>
 * @copyright 2015 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */

namespace AppserverIo\Doppelgaenger\Tests\Functional\Parser;

use AppserverIo\Doppelgaenger\Config;
use AppserverIo\Doppelgaenger\Parser\InterfaceParser;

/**
 * Some functional tests for the trait parser
 *
 * @author    Bernhard Wick <bw@appserver.io>
 * @copyright 2015 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */
class InterfaceParserTest extends \PHPUnit\Framework\TestCase
{

    /**
     * Instance of our test class
     *
     * @var \AppserverIo\Doppelgaenger\Parser\InterfaceParser $testClass
     */
    protected $testClass;

    /**
     * Instance of the result produces by our test class
     *
     * @var \AppserverIo\Doppelgaenger\Entities\Definitions\InterfaceDefinition $resultClass
     */
    protected $resultClass;

    /**
     * Default constructor
     */
    protected function setUp(): void
    {
        $filePath = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' .
            DIRECTORY_SEPARATOR . 'Data' . DIRECTORY_SEPARATOR . 'ParserTest' . DIRECTORY_SEPARATOR . 'BasicTestInterface.php';
        $this->testClass = new InterfaceParser($filePath, new Config());
        $this->resultClass = $this->testClass->getDefinition();
    }

    /**
     * Tests if the parser produces an instance of the expected interface
     *
     * @return void
     */
    public function testInstanceOfInterfaceDefinition()
    {
        $this->assertInstanceOf('\AppserverIo\Doppelgaenger\Entities\Definitions\InterfaceDefinition', $this->resultClass);
    }

    /**
     * Tests if the used structures are picked up correctly
     *
     * @return void
     */
    public function testUsedStructures()
    {
        $this->assertCount(2, $this->resultClass->getUsedStructures());
    }
}
