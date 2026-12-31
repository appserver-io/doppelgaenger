<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedAdvisedTestClass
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

namespace AppserverIo\Doppelgaenger\Tests\Data\Filter;

use AppserverIo\Psr\MetaobjectProtocol\Aop\Annotations\Advices\Before;

/**
 * Test class with an advice that alters the parameter of the constructor
 */
class PromotedAdvisedTestClass
{

    /**
     * Promotes a parameter that the advice alters
     *
     * @param integer $param The parameter
     *
     * @Before("advise(\AppserverIo\Doppelgaenger\Tests\Data\Aspects\MainAspectTestClass->paramIncrementingAdvice())")
     */
    public function __construct(public int $param)
    {
    }
}
