<?php

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertDontSee('MiaShareAiLeadCapture')
        ->assertDontSee('miashare-v1.js');
});
