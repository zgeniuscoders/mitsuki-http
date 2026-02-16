<?php

use Mitsuki\Http\Responses\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

test('response class is an instance of symfony response', function () {
    $response = new Response();

    expect($response)->toBeInstanceOf(SymfonyResponse::class);
});

test('response sets correct content and status code', function () {
    $content = 'Mitsuki Framework';
    $response = new Response($content, 201);

    expect($response->getContent())->toBe($content)
        ->and($response->getStatusCode())->toBe(201);
});