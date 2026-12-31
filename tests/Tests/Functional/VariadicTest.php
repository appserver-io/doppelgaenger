<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Functional\VariadicTest
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @license http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link    https://github.com/appserver-io/doppelgaenger
 */

namespace AppserverIo\Doppelgaenger\Tests\Functional;

use AppserverIo\Doppelgaenger\Entities\MethodInvocation;
use AppserverIo\Doppelgaenger\Tests\Data\VariadicTestClass;

/**
 * Tests if methods with any number of parameters get each of them, not an array with all of them
 */
class VariadicTest extends \PHPUnit\Framework\TestCase
{

    /**
     * The test class
     *
     * @var \AppserverIo\Doppelgaenger\Tests\Data\VariadicTestClass $testClass
     */
    protected $testClass;

    /**
     * Creates the test class, which has to be the generated one
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->testClass = new VariadicTestClass();
        $this->assertStringContainsString('cache', (new \ReflectionClass($this->testClass))->getFileName());
    }

    /**
     * Tests different numbers of parameters
     *
     * @return void
     */
    public function testNumberOfParameters()
    {
        $this->assertSame(array('a', array()), $this->testClass->typed('a'));
        $this->assertSame(array('a', array(1)), $this->testClass->typed('a', 1));
        $this->assertSame(array('a', array(1, 2, 3)), $this->testClass->typed('a', 1, 2, 3));
        $this->assertSame(array(), VariadicTestClass::onlyVariadic());
        $this->assertSame(array(1, array(2)), VariadicTestClass::onlyVariadic(1, array(2)));
    }

    /**
     * Tests if the names of named parameters are still there
     *
     * @return void
     */
    public function testNamedParameters()
    {
        $this->assertSame(array('a', array('x' => 1, 'y' => 2)), $this->testClass->typed('a', x: 1, y: 2));
        $this->assertSame(array('a', array(1, 'y' => 2), 'chainingAdvice2DOPPELGAENGEROriginal'), $this->testClass->around('a', 1, y: 2));
    }

    /**
     * Tests if references stay references
     *
     * @return void
     */
    public function testReferences()
    {
        $a = 1;
        $b = 2;
        $this->testClass->references($a, $b);

        $this->assertSame(array(2, 3), array($a, $b));
    }

    /**
     * Tests if the documented type belongs to each of the parameters
     *
     * @return void
     */
    public function testDocumentedTypes()
    {
        $object = new \stdClass();

        $this->assertSame(array(1, 2), $this->testClass->documented(1, 2));
        $this->assertSame(array(true, false), $this->testClass->documentedOnly(true, false));
        $this->assertSame(array($object), $this->testClass->documentedClass($object));
        $this->assertSame(array(1, 'a'), $this->testClass->documentedUnion(1, 'a'));
        $this->assertSame(array(), $this->testClass->documentedOnly());
    }

    /**
     * Tests if a parameter of another type than the documented one is still found
     *
     * @return void
     */
    public function testWrongDocumentedType()
    {
        $this->expectException('\AppserverIo\Doppelgaenger\Exceptions\BrokenPreconditionException');
        $this->testClass->documentedOnly(true, 'no boolean');
    }

    /**
     * Tests methods with advices
     *
     * @return void
     */
    public function testAdvices()
    {
        $this->assertSame(array('a', array(1, 2), 'chainingAdvice2DOPPELGAENGEROriginal'), $this->testClass->around('a', 1, 2));
        $this->assertSame(array('a', array(), 'chainingAdvice2DOPPELGAENGEROriginal'), $this->testClass->around('a'));
        $this->assertSame(array('a', array(1, 2)), $this->testClass->before('a', 1, 2));
    }

    /**
     * Tests if an array is only taken apart if it belongs to the variadic parameter
     *
     * @return void
     */
    public function testMethodInvocation()
    {
        $callback = function () {
            return func_get_args();
        };
        $create = function (array $parameters, $variadicPosition = null) use ($callback) {
            return new MethodInvocation(array($callback), $this, false, false, false, 'test', $parameters, __CLASS__, 'public', $variadicPosition);
        };

        $this->assertSame(array(1, array(2, 3)), $create(array('a' => 1, 'b' => array(2, 3)))->proceed());
        $this->assertSame(array(1, 2, 3), $create(array('a' => 1, 'b' => array(2, 3)), 1)->proceed());

        // an advice may leave out the variadic parameter
        $invocation = $create(array('a' => array(1), 'b' => array(2, 3)), 1);
        $invocation->setParameters(array('a' => array(4, 5)));
        $this->assertSame(array(array(4, 5)), $invocation->proceed());
    }
}
