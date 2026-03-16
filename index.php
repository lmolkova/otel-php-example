<?php

require 'vendor/autoload.php';

use Nyholm\Psr7\Response;
use Nyholm\Psr7Server\ServerRequestCreator;
use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use OpenTelemetry\API\Globals;

class HelloHandler implements RequestHandlerInterface
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $path = $request->getUri()->getPath();

        if ($path === '/' || $path === '/hello') {
            $name = $request->getQueryParams()['name'] ?? 'World';
            $phpVersion = PHP_VERSION;

            $tracer = Globals::tracerProvider()->getTracer('hello-php');
            $span = $tracer->spanBuilder('greet')->startSpan();
            $span->setAttribute('greeting.name', $name);
            $span->setAttribute('php.version', $phpVersion);
            $scope = $span->activate();

            try {
                return new Response(200, ['Content-Type' => 'text/plain'], "Hello, $name! (PHP $phpVersion)\n");
            } finally {
                $scope->detach();
                $span->end();
            }
        }

        return new Response(404, [], "Not Found\n");
    }
}

$factory = new Psr17Factory();
$creator = new ServerRequestCreator($factory, $factory, $factory, $factory);
$request = $creator->fromGlobals();

$handler = new HelloHandler();
$response = $handler->handle($request);

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header("$name: $value");
    }
}
echo $response->getBody();
