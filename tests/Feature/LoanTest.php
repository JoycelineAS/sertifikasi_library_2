<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;
use App\Models\Member;
use Carbon\Carbon;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_loan_due_date_calculation()
    {
        $book = Book::create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'publisher' => 'Test Publisher',
            'stock' => 10,
        ]);

        $member = Member::create([
            'name' => 'Test Member',
            'member_id' => 'M001',
            'email' => 'test@example.com',
        ]);

        $loanDate = '2023-01-01';

        $response = $this->post(route('loans.store'), [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => $loanDate,
        ]);

        $response->assertRedirect(route('loans.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('loans', [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => $loanDate . ' 00:00:00',
            'due_date' => '2023-01-08 00:00:00',
        ]);
    }

    public function test_loan_validation()
    {
        $response = $this->post(route('loans.store'), []);
        $response->assertSessionHasErrors(['book_id', 'member_id', 'loan_date']);
    }
}
