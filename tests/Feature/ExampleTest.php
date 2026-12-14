<?php

test('the home page redirects to the applications list', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('applications.index'));
});
