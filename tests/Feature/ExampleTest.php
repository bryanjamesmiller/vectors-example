<?php

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});

test('loads the MiaShare lead capture widget on the homepage', function () {
    $response = $this->get(route('home'));

    $response
        ->assertSee('https://selfservetest.joinlumion.com/iframe/miashare-v1.js?v=4')
        ->assertSee('MiaShareAiLeadCapture')
        ->assertSee('a3665887-9305-4a42-9c51-6cfd7fed2a0f');
});
