<?php

test('example', function () {
    $page = visit('/admin/login');

    $page->assertSee('الدخول إلى حسابك');
});
