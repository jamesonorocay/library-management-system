<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // [title, author, year, category, description]
        $books = [
            ['Noli Me Tangere', 'Jose Rizal', 1887, 'Filipiniana', 'A novel about Crisostomo Ibarra, who returns to the Philippines and uncovers the abuses of colonial rule.'],
            ['El Filibusterismo', 'Jose Rizal', 1891, 'Filipiniana', 'The sequel to Noli Me Tangere, darker and more revolutionary in tone.'],
            ['Florante at Laura', 'Francisco Balagtas', 1838, 'Filipiniana', 'A Tagalog epic poem of love, loyalty, and betrayal.'],
            ['Dekada \'70', 'Lualhati Bautista', 1983, 'Filipiniana', 'A mother\'s story during the Martial Law years.'],
            ['Ang Mga Kuwento ni Lola Basyang', 'Severino Reyes', 1925, 'Filipiniana', 'Classic Filipino fairy tales told by Lola Basyang.'],
            ['To Kill a Mockingbird', 'Harper Lee', 1960, 'Fiction', 'A young girl in Alabama watches her father defend a Black man falsely accused of a crime.'],
            ['1984', 'George Orwell', 1949, 'Fiction', 'A dystopian novel about surveillance, propaganda, and control.'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', 1925, 'Fiction', 'Jazz Age tragedy of wealth, love, and the American dream.'],
            ['Pride and Prejudice', 'Jane Austen', 1813, 'Fiction', 'Elizabeth Bennet and Mr. Darcy in a story of manners and misjudgment.'],
            ['The Hobbit', 'J.R.R. Tolkien', 1937, 'Fiction', 'Bilbo Baggins joins a company of dwarves on a quest to reclaim their treasure.'],
            ['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 1997, 'Fiction', 'A boy discovers he is a wizard and starts school at Hogwarts.'],
            ['The Alchemist', 'Paulo Coelho', 1988, 'Fiction', 'A shepherd travels in search of treasure and his personal legend.'],
            ['Sapiens', 'Yuval Noah Harari', 2011, 'History', 'A brief history of humankind from the Stone Age to today.'],
            ['Guns, Germs, and Steel', 'Jared Diamond', 1997, 'History', 'Why some societies came to dominate others.'],
            ['The Diary of a Young Girl', 'Anne Frank', 1947, 'History', 'The diary of a Jewish girl hiding during World War II.'],
            ['A Brief History of Time', 'Stephen Hawking', 1988, 'Science', 'From the Big Bang to black holes, explained for general readers.'],
            ['Cosmos', 'Carl Sagan', 1980, 'Science', 'A journey through the universe and humanity\'s place in it.'],
            ['The Selfish Gene', 'Richard Dawkins', 1976, 'Science', 'Evolution seen from the point of view of the gene.'],
            ['Atomic Habits', 'James Clear', 2018, 'Non-Fiction', 'Small changes that lead to remarkable results.'],
            ['Educated', 'Tara Westover', 2018, 'Non-Fiction', 'A memoir about growing up in a survivalist family and chasing an education.'],
            ['Clean Code', 'Robert C. Martin', 2008, 'Technology', 'A handbook of writing readable, maintainable software.'],
            ['The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 1999, 'Technology', 'Practical advice for becoming a better programmer.'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 1990, 'Technology', 'A comprehensive textbook on algorithms.'],
            ['Merriam-Webster\'s Collegiate Dictionary', 'Merriam-Webster', 2003, 'Reference', 'A trusted English dictionary for students and professionals.'],
            ['World Atlas', 'National Geographic', 2020, 'Reference', 'Maps and facts about every region of the world.'],
        ];

        foreach ($books as [$title, $author, $year, $category, $description]) {
            Book::create([
                'title'       => $title,
                'author'      => $author,
                'year'        => $year,
                'description' => $description,
                'category_id' => Category::where('name', $category)->value('id'),
            ]);
        }
    }
}
