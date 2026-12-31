<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedReferenceTestClass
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

/**
 * Test class with a constructor that promotes a reference, on one line and without a body
 */
class PromotedReferenceTestClass
{

    /**
     * Promotes a reference
     *
     * @param array $list The reference
     */
    public function __construct(public array &$list) {}
}
