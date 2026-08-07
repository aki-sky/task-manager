<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_can_get_contacts()
    {
        Contact::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data',
            'links',
            'meta'
        ]);
    }

    public function test_api_can_show_contact()
    {
        $contact = Contact::factory()->create();

        $response = $this->getJson(
            "/api/v1/contacts/{$contact->id}"
        );

        $response->assertStatus(200);

        $response->assertJson([
            'data' => [
                'id' => $contact->id
            ]
        ]);
    }

    public function test_api_returns_404_when_contact_not_found()
    {
        $response = $this->getJson(
            '/api/v1/contacts/9999'
        );

        $response->assertStatus(404);

        $response->assertJson([
            'error' => 'お問い合わせが見つかりませんでした。'
        ]);
    }

    public function test_api_can_create_contact()
    {
        $category = Category::factory()->create();

        $data = [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'category_id' => $category->id,
            'detail' => 'お問い合わせ内容',
        ];


        $response = $this->postJson(
            '/api/v1/contacts',
            $data
        );


        $response->assertStatus(201);


        $this->assertDatabaseHas(
            'contacts',
            [
                'email' => 'test@example.com'
            ]
        );
    }

    public function test_api_contact_validation_error()
    {
        $response = $this->postJson(
            '/api/v1/contacts',
            []
        );


        $response->assertStatus(422);


        $response->assertJsonStructure([
            'errors'
        ]);
    }

    public function test_api_can_update_contact()
    {
        $contact = Contact::factory()->create();

        $response = $this->putJson(
            "/api/v1/contacts/{$contact->id}",
            [
                'first_name' => '変更後',
                'last_name' => $contact->last_name,
                'gender' => $contact->gender,
                'email' => $contact->email,
                'tel' => $contact->tel,
                'address' => $contact->address,
                'category_id' => $contact->category_id,
                'detail' => $contact->detail,
            ]
        );

        $response->assertStatus(200);
    }

    public function test_api_update_not_found_contact()
    {
        $response = $this->putJson(
            '/api/v1/contacts/9999',
            [
                'first_name' => '変更'
            ]
        );


        $response->assertStatus(404);


        $response->assertJson([
            'error' => 'お問い合わせが見つかりませんでした。'
        ]);
    }

    public function test_api_can_delete_contact()
    {
        $contact = Contact::factory()->create();


        $response = $this->deleteJson(
            "/api/v1/contacts/{$contact->id}"
        );


        $response->assertStatus(204);


        $this->assertDatabaseMissing(
            'contacts',
            [
                'id' => $contact->id
            ]
        );
    }

    public function test_api_delete_not_found_contact()
    {
        $response = $this->deleteJson(
            '/api/v1/contacts/9999'
        );


        $response->assertStatus(404);


        $response->assertJson([
            'error' => 'お問い合わせが見つかりませんでした。'
        ]);
    }
}
