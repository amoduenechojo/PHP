<?php

use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    public function testDispatchesToAMatchingStaticRoute()
    {
        $router = new Router();
        $called = false;

        $router->get('/rooms/available', function () use (&$called) {
            $called = true;
        });

        $router->dispatch('GET', '/rooms/available');

        $this->assertTrue($called);
    }

    public function testDispatchesToARouteWithAPlaceholderAndPassesTheValue()
    {
        $router = new Router();
        $receivedId = null;

        $router->get('/guests/{id}', function ($id) use (&$receivedId) {
            $receivedId = $id;
        });

        $router->dispatch('GET', '/guests/42');

        $this->assertEquals('42', $receivedId);
    }

    public function testDoesNotMatchARouteRegisteredForADifferentHttpMethod()
    {
        $router = new Router();
        $getCalled = false;
        $postCalled = false;

        $router->get('/guests', function () use (&$getCalled) { $getCalled = true; });
        $router->post('/guests', function () use (&$postCalled) { $postCalled = true; });

        $router->dispatch('POST', '/guests');

        $this->assertFalse($getCalled);
        $this->assertTrue($postCalled);
    }

    public function testStripsQueryStringWhenMatching()
    {
        $router = new Router();
        $called = false;

        $router->get('/rooms', function () use (&$called) { $called = true; });

        $router->dispatch('GET', '/rooms?status=available');

        $this->assertTrue($called);
    }

    public function testRespondsWithA404JsonPayloadWhenNoRouteMatches()
    {
        $router = new Router();

        ob_start();
        $router->dispatch('GET', '/does-not-exist');
        $output = ob_get_clean();

        $payload = json_decode($output, true);

        $this->assertEquals(404, http_response_code());
        $this->assertFalse($payload['success']);
    }
}
