<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_contact_form_can_be_displayed()
    {
        Category::factory()->create([
            'content' => '商品について'
        ]);

        Tag::factory()->create([
            'name' => '重要'
        ]);


        $response = $this->get('/');


        $response->assertStatus(200);

        $response->assertViewHas('categories');

        $response->assertViewHas('tags');

        $response->assertSee('商品について');

        $response->assertSee('重要');
    }

    public function test_thanks_page_can_be_displayed()
    {
        $response = $this->get('/contacts/thanks');

        $response->assertStatus(200);

        $response->assertViewIs('contact.thanks');
    }

    public function test_contact_confirm_page_is_displayed()
    {
        $category = Category::factory()->create();


        $response = $this->post('/contacts/confirm', [

            'first_name' => '太郎',
            'last_name' => '山田',

            'gender' => 1,

            'email' => 'test@example.com',

            'tel' => '09012345678',

            'address' => '東京都',

            'building' => 'ビル',

            'category_id' => $category->id,

            'detail' => 'お問い合わせ内容',

            'tags' => []

        ]);


        $response->assertStatus(200);


        $response->assertViewIs('contact.confirm');


        $response->assertSee('太郎');

        $response->assertSee('test@example.com');
    }

    public function test_contact_confirm_validation_error()
    {

        $response = $this->post('/contacts/confirm', [

            'first_name' => '',

            'email' => 'aaa',

            'tel' => '123'

        ]);


        $response
            ->assertSessionHasErrors([
                'first_name',
                'email',
                'tel'
            ]);
    }

    public function test_contact_can_be_saved()
    {

        $category = Category::factory()->create();


        $tags = Tag::factory()
            ->count(2)
            ->create();


        $response = $this->post('/contacts', [

            'first_name' => '太郎',

            'last_name' => '山田',

            'gender' => 1,

            'email' => 'test@example.com',

            'tel' => '09012345678',

            'address' => '東京都',

            'building' => '',

            'category_id' => $category->id,

            'detail' => '問い合わせ',

            'tags' => $tags->pluck('id')->toArray()

        ]);



        $response
            ->assertRedirect('/contacts/thanks');



        $this->assertDatabaseHas('contacts', [

            'email' => 'test@example.com'

        ]);



        foreach ($tags as $tag) {

            $this->assertDatabaseHas(
                'contact_tag',
                [
                    'tag_id' => $tag->id
                ]
            );
        }
    }

    public function test_contact_store_validation_error()
    {

        $response = $this->post('/contacts', [

            'email' => 'invalid'

        ]);


        $response
            ->assertSessionHasErrors();
    }
}
