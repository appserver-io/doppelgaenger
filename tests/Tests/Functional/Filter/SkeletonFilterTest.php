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

use AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedAdvisedTestClass;
use AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedPropertiesTestClass;
use AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedReferenceTestClass;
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
     * Tests if functions with additional whitespaces in between the function keyword and the name are generated correctly
     * @see https://github.com/appserver-io/appserver/issues/1121
     *
     * @return void
     */
    public function testMethodWithAdditionalSpacesBeforeTheName()
    {
        $this->testClass->methodWithAdditionalSpacesBeforeTheName();
    }

    /**
     * Tests if the parameters of a constructor get promoted to properties, that its body can use already
     *
     * @return void
     */
    public function testPromotedProperties()
    {
        $object = new PromotedPropertiesTestClass('a', 'b', 2, 'c');

        $this->assertSame(array('a', 'b', 2, 'c'), $object->seen);
        $this->assertSame(array('a', 2), $object->getHidden());
        $this->assertSame('c', $object->readonly);
        $this->assertNan($object->only);
        $this->assertSame('constant', $object->visibility);
        $this->assertFalse(property_exists($object, 'plain'));
    }

    /**
     * Tests if promoted properties look the same as those of the original class
     *
     * @return void
     */
    public function testPromotedPropertiesKeepTheirDeclaration()
    {
        $class = new \ReflectionClass(PromotedPropertiesTestClass::class);
        $this->assertStringContainsString('cache', $class->getFileName());

        $this->assertTrue($class->getProperty('private')->isPrivate());
        $this->assertTrue($class->getProperty('protected')->isProtected());
        $this->assertTrue($class->getProperty('protected')->isPromoted());
        $this->assertTrue($class->getProperty('readonly')->isReadOnly());
        $this->assertTrue($class->getProperty('only')->isReadOnly());
        $this->assertSame('?string', (string) $class->getProperty('readonly')->getType());
    }

    /**
     * Tests if a promoted reference stays a reference
     *
     * @return void
     */
    public function testPromotedReference()
    {
        $list = array(1);
        $object = new PromotedReferenceTestClass($list);
        $list[] = 2;

        $this->assertStringContainsString('cache', (new \ReflectionClass($object))->getFileName());
        $this->assertSame(array(1, 2), $object->list);
    }

    /**
     * Tests if a promoted property gets the value of the parameter that an advice altered
     *
     * @return void
     */
    public function testPromotedPropertyWithAlteredParameter()
    {
        $object = new PromotedAdvisedTestClass(1);

        $this->assertSame(2, $object->param);
    }
}
