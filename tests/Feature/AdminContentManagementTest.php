<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_content_page_is_accessible(): void
    {
        $response = $this->get('/admin/content');

        $response->assertStatus(200);
        $response->assertSee('Kelola Konten');
    }
}
