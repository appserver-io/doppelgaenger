<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Functional\Filter\SkeletonFilterTest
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
 * @copyright 2019 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */

namespace AppserverIo\Doppelgaenger\Tests\Functional\Filter;

use AppserverIo\Doppelgaenger\Tests\Data\Filter\SkeletonFilterTestClass;

/**
 * Some functional tests for the class parser
 *
 * @author    Bernhard Wick <bw@appserver.io>
 * @copyright 2019 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */
class SkeletonFilterTest extends \PHPUnit\Framework\TestCase
{

    /**
     * Instance of our test class
     *
     * @var \AppserverIo\Doppelgaenger\Parser\ClassParser $testClass
     */
    protected $testClass;

    /**
     * Default constructor
     */
    protected function setUp(): void
    {
        $this->testClass = new SkeletonFilterTestClass();
    }

    /**
     * Tests if default values, attributes and comments with commas do not separate parameters
     *
     * @return void
     */
    public function testMethodWithCommasInItsParameters()
    {
        $this->assertSame(
            array(array(1, 2, 3), array('a' => array(1, 2), 'b' => 3), array(1, array(2, 3), 4), 'a, $b = (c', 5),
            $this->testClass->methodWithCommasInItsParameters()
        );
        $this->assertSame(
            array(array(), array(), array(), 'd', 6),
            $this->testClass->methodWithCommasInItsParameters(array(), array(), array(), 'd', 6)
        );
    }

    /**
     * Tests if functions with additional whitespaces in between the function keyword and the name are generated correctly
     * @see https://github.com/appserver-io/appserver/issues/1121
     *
     * @return void
     */
    public function testMethodWithAdditionalSpacesBeforeTheName()
    {
        $this->testClass->methodWithAdditionalSpacesBeforeTheName();
    }
}
