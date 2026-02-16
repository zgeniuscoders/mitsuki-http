<?php

use Mitsuki\Http\Responses\JsonResponse;
use Symfony\Component\HttpFoundation\JsonResponse as SymfonyJsonResponse;

test('json response class is an instance of symfony json response', function () {
    $response = new JsonResponse();

    expect($response)->toBeInstanceOf(SymfonyJsonResponse::class);
});

test('json response automatically encodes data and sets headers', function () {
    $data = ['success' => true, 'message' => 'Data received'];
    $response = new JsonResponse($data);

    expect($response->getContent())->toBe(json_encode($data))
        ->and($response->headers->get('Content-Type'))->toBe('application/json');
});