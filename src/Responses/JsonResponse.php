<?php

namespace Mitsuki\Http\Responses;

use Symfony\Component\HttpFoundation\JsonResponse as JsonResponseAlias;

/**
 * Class JsonResponse
 *
 * Provides a standardized way to send JSON-encoded responses within the
 * Mitsuki framework, leveraging Symfony's JsonResponse for performance
 * and security.
 *
 * @package Mitsuki\Http\Responses
 * @author  Zgenius Matondo <zgeniuscoders@gmail.com>
 */
class JsonResponse extends JsonResponseAlias
{
    /**
     * Extend this class to add custom headers, encoding options,
     * or data wrapping specific to your API requirements.
     */
}