<?php

namespace Tests\Feature;

use Tests\TestCase;

class SyncApiTest extends TestCase
{
    public function test_sync_api_rejects_non_string_query(): void
    {
        $response = $this->postJson('/api/books/sync', [
            'query' => 12345,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['query']);
    }

    public function test_sync_api_rejects_query_longer_than_100_characters(): void
    {
        $response = $this->postJson('/api/books/sync', [
            'query' => str_repeat('a', 101),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['query']);
    }
}
