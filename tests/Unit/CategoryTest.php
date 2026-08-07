<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;


    public function test_category_has_many_contacts()
    {
        $category = Category::factory()->create();

        Contact::factory()
            ->count(2)
            ->create([
                'category_id' => $category->id
            ]);

        $this->assertCount(
            2,
            $category->contacts
        );

        foreach ($category->contacts as $contact) {

            $this->assertEquals(
                $category->id,
                $contact->category_id
            );
        }
    }
}
