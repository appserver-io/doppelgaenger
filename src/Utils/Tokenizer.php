<?php

/**
 * \AppserverIo\Doppelgaenger\Utils\Tokenizer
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

namespace AppserverIo\Doppelgaenger\Utils;

/**
 * Since PHP 8.0 a name with a namespace is one single token. The parsers and stream
 * filters expect the sequence of T_STRING and T_NS_SEPARATOR of the versions before.
 */
class Tokenizer
{

    /**
     * Does the same as token_get_all(), but splits names with a namespace.
     *
     * @param string $code The code to parse
     *
     * @return array The tokens
     */
    public static function getAll($code)
    {
        $tokens = array();
        foreach (token_get_all($code) as $token) {
            if (is_array($token) === false || in_array($token[0], array(T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED, T_NAME_RELATIVE)) === false) {
                $tokens[] = $token;
                continue;
            }
            foreach (preg_split('/(\\\\)/', $token[1], -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $i => $part) {
                if ($part === '\\') {
                    $tokens[] = array(T_NS_SEPARATOR, $part, $token[2]);
                } elseif ($i === 0 && $token[0] === T_NAME_RELATIVE) {
                    $tokens[] = array(T_NAMESPACE, $part, $token[2]);
                } else {
                    $tokens[] = array(T_STRING, $part, $token[2]);
                }
            }
        }
        return $tokens;
    }
}
