<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Data\VariadicTestClass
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

namespace AppserverIo\Doppelgaenger\Tests\Data;

use AppserverIo\Psr\MetaobjectProtocol\Aop\Annotations\Advices\Around;
use AppserverIo\Psr\MetaobjectProtocol\Aop\Annotations\Advices\Before;

/**
 * Test class with methods that take any number of parameters
 */
class VariadicTestClass
{

    /**
     * @return array
     */
    public function typed(string $first, int ...$numbers)
    {
        return array($first, $numbers);
    }

    /**
     * @return array
     */
    public static function onlyVariadic(...$values)
    {
        return $values;
    }

    /**
     * @return void
     */
    public function references(&...$values)
    {
        foreach ($values as &$value) {
            $value++;
        }
    }

    /**
     * @param int ...$numbers Documented in the usual way
     *
     * @return array
     */
    public function documented(int ...$numbers)
    {
        return $numbers;
    }

    /**
     * @param boolean $values Not checked by PHP itself
     *
     * @return array
     */
    public function documentedOnly(...$values)
    {
        return $values;
    }

    /**
     * @param \stdClass ...$objects Instances of a class
     *
     * @return array
     */
    public function documentedClass(...$objects)
    {
        return $objects;
    }

    /**
     * @param int|string ...$values Of several types
     *
     * @return array
     */
    public function documentedUnion(int|string ...$values)
    {
        return $values;
    }

    /**
     * @return array
     *
     * @Around("advise(\AppserverIo\Doppelgaenger\Tests\Data\Aspects\MainAspectTestClass->chainingAdvice2())")
     */
    public function around($first, int ...$numbers)
    {
        return array($first, $numbers);
    }

    /**
     * @return array
     *
     * @Before("advise(\AppserverIo\Doppelgaenger\Tests\Data\Aspects\MethodInvocationTestAspect->basicBeforeAdvice())")
     */
    public function before($first, int ...$numbers)
    {
        return array($first, $numbers);
    }
}
