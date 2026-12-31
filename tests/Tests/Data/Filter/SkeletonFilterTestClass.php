<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Data\Filter\SkeletonFilterTestClass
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

namespace AppserverIo\Doppelgaenger\Tests\Data\Filter;

/**
 * Test class for testing skeleton filter support
 *
 * @author    Bernhard Wick <bw@appserver.io>
 * @copyright 2019 TechDivision GmbH - <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/doppelgaenger
 * @link      http://www.appserver.io/
 */
class SkeletonFilterTestClass
{

    /**
     * Test method which is declared with additional spaces in between the "function" keyword and the method name
     *
     * @return void
     */
    public function  methodWithAdditionalSpacesBeforeTheName()
    {
    }

    /**
     * Test method with commas and dollar signs in its default values, an attribute and the comments
     *
     * @param array   $list     A list
     * @param array   $map      A map with a list in it
     * @param array   $function In the syntax of old
     * @param string  $string   A string with everything that separates parameters
     * @param integer $last     The last one
     *
     * @return array
     */
    public function methodWithCommasInItsParameters(
        array $list = [1, 2, 3],
        array $map = ['a' => [1, 2], 'b' => 3], // the $map, with a list
        array $function = array(1, array(2, 3), 4),
        #[\AppserverIo\Doppelgaenger\Tests\Data\Filter\Unknown(1, name: 'a, $b', other: [2, 3])]
        string $string = 'a, $b = (c', /* not, $this */
        int $last = 5 // no comma
    ) {
        return array($list, $map, $function, $string, $last);
    }
}
