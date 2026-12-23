<?php

test('the homepage redirects to the course list', function () {
    $response = $this->get('/');

    $response->assertRedirect('/courses');
});
