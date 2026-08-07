<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Tag;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TagTest extends TestCase
{
    use RefreshDatabase;


    public function test_tag_belongs_to_many_contacts()
    {
        $tag = Tag::factory()->create();

        $contact1 = Contact::factory()->create();
        $contact2 = Contact::factory()->create();

        $tag->contacts()->sync([
            $contact1->id,
            $contact2->id
        ]);

        $this->assertDatabaseHas(
            'contact_tag',
            [
                'tag_id' => $tag->id,
                'contact_id' => $contact1->id
            ]
        );


        $this->assertDatabaseHas(
            'contact_tag',
            [
                'tag_id' => $tag->id,
                'contact_id' => $contact2->id
            ]
        );

        $this->assertCount(
            2,
            $tag->contacts
        );
    }
}
