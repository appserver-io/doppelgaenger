<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Functional\PropertyTest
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

namespace AppserverIo\Doppelgaenger\Tests\Functional;

use AppserverIo\Doppelgaenger\Tests\Data\PropertyTestClass;

/**
 * Will test the invariant enforced attribute access
 *
 * @author    Bernhard Wick <bw@appserver.io>
 * @copyright 2015 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */
class PropertyTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @var \AppserverIo\Doppelgaenger\Tests\Data\PropertyTestClass $propertyTestClass Our test class
     */
    private $propertyTestClass;

    /**
     * We need the test class from the beginning
     */
    protected function setUp(): void
    {
        $this->propertyTestClass = new PropertyTestClass();
    }

    /**
     * Check if we get a MissingPropertyException
     *
     * @return null
     *
     */
    public function testMissingPropertyRead()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\MissingPropertyException::class);
        $test = $this->propertyTestClass->notExistingProperty;
    }

    /**
     * Check if we get a MissingPropertyException
     *
     * @return null
     *
     */
    public function testMissingPropertyWrite()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\MissingPropertyException::class);
        $this->propertyTestClass->notExistingProperty = 'test';
    }

    /**
     * Check if we get an InvalidArgumentException
     *
     * @return null
     *
     */
    public function testPrivatePropertyWrite()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\InvalidArgumentException::class);
        $this->propertyTestClass->privateNonCheckedProperty = 'test';
    }

    /**
     * Check if we get an InvalidArgumentException
     *
     * @return null
     *
     */
    public function testPrivatePropertyRead()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\InvalidArgumentException::class);
        $test = $this->propertyTestClass->privateNonCheckedProperty;
    }

    /**
     * Check if we get an InvalidArgumentException
     *
     * @return null
     *
     */
    public function testPrivateCheckedPropertyWrite()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\InvalidArgumentException::class);
        $this->propertyTestClass->privateCheckedProperty = 'test';
    }

    /**
     * Check if we get an InvalidArgumentException
     *
     * @return null
     *
     */
    public function testPrivateCheckedPropertyRead()
    {
        $this->expectException(\AppserverIo\Doppelgaenger\Exceptions\InvalidArgumentException::class);
        $test = $this->propertyTestClass->privateCheckedProperty;
    }

    /**
     * Check if we get any Exception
     *
     * @return null
     */
    public function testPublicPropertyWrite()
    {
        $this->propertyTestClass->publicNonCheckedProperty = 'test';
    }

    /**
     * Check if we get any Exception
     *
     * @return null
     */
    public function testPublicPropertyRead()
    {
        $test = $this->propertyTestClass->publicNonCheckedProperty;
    }

    /**
     * Check if we get any Exception
     *
     * @return null
     */
    public function testPublicQueckedProperty()
    {
        $this->propertyTestClass->publicCheckedProperty = 27.42;
        $test = $this->propertyTestClass->publicCheckedProperty;

        $this->assertEquals($test, 27.42);
    }
}
