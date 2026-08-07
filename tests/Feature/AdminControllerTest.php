<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin()
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_admin()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/admin');

        $response->assertStatus(200);

        $response->assertViewIs('admin.index');

        $response->assertViewHas('contacts');

        $response->assertViewHas('categories');

        $response->assertViewHas('tags');
    }

    public function test_admin_can_search_contacts_by_keyword()
    {
        $user = User::factory()->create();


        Contact::factory()->create([
            'first_name' => '太郎',
            'email' => 'taro@example.com',
        ]);


        Contact::factory()->create([
            'first_name' => '花子',
            'email' => 'hanako@example.com',
        ]);



        $response = $this
            ->actingAs($user)
            ->get('/admin?keyword=太郎');


        $response->assertStatus(200);

        $response->assertSee('太郎');

        $response->assertDontSee('花子');
    }

    public function test_admin_can_filter_by_gender()
    {
        $user = User::factory()->create();


        $male = Contact::factory()->create([
            'gender' => 1,
            'first_name' => '太郎',
        ]);


        $female = Contact::factory()->create([
            'gender' => 2,
            'first_name' => '花子',
        ]);


        $response = $this
            ->actingAs($user)
            ->get('/admin?gender=1');


        $response->assertStatus(200);

        $response->assertSee('太郎');

        $response->assertDontSee('花子');
    }

    public function test_admin_can_filter_by_category()
    {
        $user = User::factory()->create();


        $categoryA = Category::factory()->create([
            'content' => '商品'
        ]);


        $categoryB = Category::factory()->create([
            'content' => 'その他'
        ]);



        Contact::factory()->create([
            'category_id' => $categoryA->id,
            'first_name' => '商品問い合わせ'
        ]);


        Contact::factory()->create([
            'category_id' => $categoryB->id,
            'first_name' => 'その他問い合わせ'
        ]);



        $response = $this
            ->actingAs($user)
            ->get(
                "/admin?category_id={$categoryA->id}"
            );



        $response->assertSee('商品問い合わせ');

        $response->assertDontSee('その他問い合わせ');
    }

    public function test_admin_can_filter_by_date()
    {
        $user = User::factory()->create();


        Contact::factory()->create([
            'first_name' => '対象',
            'created_at' => '2026-08-07 10:00:00'
        ]);


        Contact::factory()->create([
            'first_name' => '対象外',
            'created_at' => '2026-08-01 10:00:00'
        ]);



        $response = $this
            ->actingAs($user)
            ->get('/admin?date=2026-08-07');



        $response->assertSee('対象');

        $response->assertDontSee('対象外');
    }

    public function test_admin_contacts_are_paginated()
    {
        $user = User::factory()->create();


        Contact::factory()
            ->count(25)
            ->create();



        $response = $this
            ->actingAs($user)
            ->get('/admin');


        $contacts = $response->viewData('contacts');


        $this->assertEquals(
            20,
            $contacts->perPage()
        );
    }

    public function test_admin_can_show_contact_detail()
    {
        $user = User::factory()->create();


        $category = Category::factory()->create();


        $contact = Contact::factory()->create([
            'category_id' => $category->id
        ]);



        $response = $this
            ->actingAs($user)
            ->get(
                "/admin/contacts/{$contact->id}"
            );



        $response->assertStatus(200);

        $response->assertViewIs('admin.show');

        $response->assertSee($category->content);
    }

    public function test_admin_can_delete_contact()
    {
        $user = User::factory()->create();


        $contact = Contact::factory()->create();



        $response = $this
            ->actingAs($user)
            ->delete(
                "/admin/contacts/{$contact->id}"
            );



        $response->assertRedirect('/admin');


        $this->assertDatabaseMissing(
            'contacts',
            [
                'id' => $contact->id
            ]
        );
    }
}
