<?php

namespace Mitsuki\Http\Responses;

use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Class Response
 *
 * This class serves as the base HTTP response for the Mitsuki framework,
 * extending Symfony's Response to allow for framework-specific
 * modifications and fluent response handling.
 *
 * @package Mitsuki\Http\Responses
 * @author  Zgenius Matondo <zgeniuscoders@gmail.com>
 */
class Response extends SymfonyResponse
{
    /**
     * Custom response logic, such as JSON helpers or status
     * code abstractions, can be implemented here.
     */
}