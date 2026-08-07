<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TagControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tag_management()
    {
        $tag = Tag::factory()->create();


        $response = $this->get(
            "/admin/tags/{$tag->id}/edit"
        );


        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_tag_edit_page()
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create([
            'name' => '重要'
        ]);


        $response = $this
            ->actingAs($user)
            ->get(
                "/admin/tags/{$tag->id}/edit"
            );


        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_tag()
    {
        $user = User::factory()->create();



        $response = $this
            ->actingAs($user)
            ->post('/admin/tags', [

                'name' => '新規タグ'

            ]);



        $response->assertRedirect('/admin');


        $this->assertDatabaseHas(
            'tags',
            [
                'name' => '新規タグ'
            ]
        );
    }

    public function test_tag_name_is_required()
    {
        $user = User::factory()->create();



        $response = $this
            ->actingAs($user)
            ->post('/admin/tags', [

                'name' => '',

            ]);



        $response->assertSessionHasErrors([
            'name'
        ]);
    }

    public function test_tag_name_has_max_length()
    {
        $user = User::factory()->create();



        $response = $this
            ->actingAs($user)
            ->post('/admin/tags', [

                'name' => str_repeat('a', 256)

            ]);



        $response->assertSessionHasErrors([
            'name'
        ]);
    }

    public function test_duplicate_tag_name_is_rejected()
    {
        $user = User::factory()->create();



        Tag::factory()->create([
            'name' => '重要'
        ]);



        $response = $this
            ->actingAs($user)
            ->post('/admin/tags', [

                'name' => '重要'

            ]);



        $response->assertSessionHasErrors([
            'name'
        ]);
    }

    public function test_tag_can_keep_same_name_when_updated()
    {
        $user = User::factory()->create();


        $tag = Tag::factory()->create([
            'name' => '重要'
        ]);



        $response = $this
            ->actingAs($user)
            ->put(
                "/admin/tags/{$tag->id}",
                [
                    'name' => '重要'
                ]
            );



        $response->assertRedirect('/admin');


        $this->assertDatabaseHas(
            'tags',
            [
                'id' => $tag->id,
                'name' => '重要'
            ]
        );
    }

    public function test_tag_cannot_update_to_existing_name()
    {
        $user = User::factory()->create();



        Tag::factory()->create([
            'name' => '既存タグ'
        ]);



        $tag = Tag::factory()->create([
            'name' => '変更前'
        ]);



        $response = $this
            ->actingAs($user)
            ->put(
                "/admin/tags/{$tag->id}",
                [
                    'name' => '既存タグ'
                ]
            );



        $response->assertSessionHasErrors([
            'name'
        ]);
    }

    public function test_tag_can_be_deleted()
    {
        $user = User::factory()->create();


        $tag = Tag::factory()->create();



        $response = $this
            ->actingAs($user)
            ->delete(
                "/admin/tags/{$tag->id}"
            );



        $response->assertRedirect('/admin');


        $this->assertDatabaseMissing(
            'tags',
            [
                'id' => $tag->id
            ]
        );
    }
}
