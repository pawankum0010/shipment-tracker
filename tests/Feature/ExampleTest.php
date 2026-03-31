<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertRedirect('/shipments');

    $this->get('/shipments')->assertOk();
});
