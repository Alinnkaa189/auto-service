<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Главная страница редиректит на /login, если гость не авторизован.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        
        // Ожидаем 302 (редирект на вход), а не 200
        $response->assertStatus(302);
    }
}