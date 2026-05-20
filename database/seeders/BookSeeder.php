<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

            // $table->uuid('id')->primary();
            // $table->string('title');
            // // $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            // $table->string('description');
            // $table->timestamps();

            $books = [
                ['title' => 'Book 1', 'description' => 'Description 1'],
                ['title' => 'Book 2', 'description' => 'Description 2'],
                ['title' => 'Book 3', 'description' => 'Description 3'],
            ];

            foreach($books as $book){
                book::create($book);
            }

    }
}
