<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;

class BookTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_book_screen_can_be_rendered()
    {
        $response = $this->get(route('books.create'));
        $response->assertStatus(200);
    }

    public function test_new_book_can_be_added()
    {
        $bookData = [
            'title' => 'New Test Book',
            'author' => 'New Author',
            'publisher' => 'New Publisher',
            'stock' => 5,
        ];

        $response = $this->post(route('books.store'), $bookData);

        $response->assertRedirect(route('catalog.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('books', $bookData);
    }

    public function test_add_book_validation()
    {
        $response = $this->post(route('books.store'), []);
        $response->assertSessionHasErrors(['title', 'author', 'publisher', 'stock']);
    }
}
