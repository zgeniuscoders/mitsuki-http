<?php

use Mitsuki\Http\Requests\Request;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

test('request class is an instance of symfony request', function () {
    $request = new Request();

    expect($request)->toBeInstanceOf(SymfonyRequest::class);
});

test('request can capture and retrieve data', function () {
    $request = Request::create('/test', 'GET', ['user' => 'Zgenius']);

    expect($request->query->get('user'))->toBe('Zgenius')
        ->and($request->getPathInfo())->toBe('/test')
        ->and($request->getMethod())->toBe('GET');
});