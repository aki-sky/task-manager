<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactTest extends TestCase
{
    use RefreshDatabase;


    public function test_contact_belongs_to_category()
    {
        $category = Category::factory()->create();

        $contact = Contact::factory()->create([
            'category_id' => $category->id
        ]);

        $this->assertEquals(
            $category->id,
            $contact->category->id
        );
    }



    public function test_contact_can_sync_tags()
    {
        $contact = Contact::factory()->create();

        $tag1 = Tag::factory()->create();
        $tag2 = Tag::factory()->create();

        $contact->tags()->sync([
            $tag1->id,
            $tag2->id
        ]);

        $this->assertDatabaseHas(
            'contact_tag',
            [
                'contact_id' => $contact->id,
                'tag_id' => $tag1->id
            ]
        );


        $this->assertDatabaseHas(
            'contact_tag',
            [
                'contact_id' => $contact->id,
                'tag_id' => $tag2->id
            ]
        );

        $this->assertCount(
            2,
            $contact->tags
        );
    }
}
