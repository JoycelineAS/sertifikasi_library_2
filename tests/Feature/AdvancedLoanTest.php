<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Carbon\Carbon;

class AdvancedLoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_loan_book_if_no_stock_available()
    {
        $book = Book::create([
            'title' => 'Limited Edition',
            'author' => 'Author',
            'publisher' => 'Publisher',
            'stock' => 1,
        ]);

        $member1 = Member::create(['name' => 'M1', 'member_id' => '001', 'email' => 'm1@e.com']);
        $member2 = Member::create(['name' => 'M2', 'member_id' => '002', 'email' => 'm2@e.com']);

        // First loan (Success)
        Loan::create([
            'book_id' => $book->id,
            'member_id' => $member1->id,
            'loan_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        // Second loan (Should Fail)
        $response = $this->post(route('loans.store'), [
            'book_id' => $book->id,
            'member_id' => $member2->id,
            'loan_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors(['book_id']);
        $this->assertEquals(1, Loan::count());
    }

    public function test_can_return_book()
    {
        $book = Book::create(['title' => 'T', 'author' => 'A', 'publisher' => 'P', 'stock' => 5]);
        $member = Member::create(['name' => 'M', 'member_id' => '001', 'email' => 'm@e.com']);

        $loan = Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $response = $this->put(route('loans.update', $loan));

        $response->assertRedirect();
        $this->assertNotNull($loan->fresh()->returned_at);
    }

    public function test_detail_views_are_accessible()
    {
        $book = Book::create(['title' => 'T', 'author' => 'A', 'publisher' => 'P', 'stock' => 5]);
        $member = Member::create(['name' => 'M', 'member_id' => '002', 'email' => 'm2@e.com']);

        $this->get(route('books.show', $book))->assertStatus(200);
        $this->get(route('members.show', $member))->assertStatus(200);
    }

    public function test_stock_becomes_available_after_return()
    {
        $book = Book::create([
            'title' => 'Return Test',
            'author' => 'Author',
            'publisher' => 'Pub',
            'stock' => 1,
        ]);

        $member = Member::create(['name' => 'M', 'member_id' => '003', 'email' => 'm3@e.com']);

        // Loan out
        $loan = Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        // Return it
        $this->put(route('loans.update', $loan));

        // Loan again (Should Success)
        $response = $this->post(route('loans.store'), [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(2, Loan::count()); // 1 returned + 1 active
    }
}
