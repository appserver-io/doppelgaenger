<?php

/**
 * \AppserverIo\Doppelgaenger\Tests\Data\Filter\PromotedPropertiesTestClass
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
 * Test class with a constructor that promotes its parameters
 */
class PromotedPropertiesTestClass
{

    /**
     * What the body of the constructor found in the properties
     *
     * @var array $seen
     */
    public $seen;

    /**
     * Promotes some of its parameters
     *
     * @param string      $private    A private property
     * @param mixed       $plain      Not promoted
     * @param integer     $protected  A protected property
     * @param string|null $readonly   A readonly property with a visibility
     * @param float       $only       A property that is readonly only
     * @param string      $visibility A default value that looks like a modifier
     */
    public function __construct(
        private string $private,
        $plain,
        #[\SensitiveParameter] protected int $protected = 1,
        public readonly ?string $readonly = null,
        readonly float $only = NAN,
        public string $visibility = self::PRIVATE,
    ) {
        $this->seen = array($this->private, $plain, $this->protected, $this->readonly);
    }

    /**
     * A constant with the name of a modifier
     *
     * @var string PRIVATE
     */
    const PRIVATE = 'constant';

    /**
     * Returns the properties that are not public
     *
     * @return array
     */
    public function getHidden()
    {
        return array($this->private, $this->protected);
    }
}
