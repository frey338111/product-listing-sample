<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HmhCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_id' => 1,
                'title' => 'Fantasy',
                'description' => 'Magic, mythical worlds, quests, and legendary characters for readers who enjoy imaginative adventures beyond ordinary reality.',
            ],
            [
                'category_id' => 2,
                'title' => 'Science Fiction',
                'description' => 'Future technology, space travel, artificial intelligence, and speculative ideas exploring how science reshapes human life.',
            ],
            [
                'category_id' => 3,
                'title' => 'Mystery',
                'description' => 'Puzzles, clues, suspects, and investigations built around secrets, crimes, and surprising discoveries.',
            ],
            [
                'category_id' => 4,
                'title' => 'Romance',
                'description' => 'Character-driven stories centered on relationships, emotional growth, attraction, and hopeful endings.',
            ],
            [
                'category_id' => 5,
                'title' => 'History',
                'description' => 'Books about past events, historical figures, civilizations, conflicts, and the forces that shaped societies.',
            ],
            [
                'category_id' => 6,
                'title' => 'Self Help',
                'description' => 'Practical guidance for habits, mindset, productivity, confidence, wellbeing, and personal development.',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('hmh_category')->updateOrInsert(
                ['category_id' => $category['category_id']],
                $category
            );
        }
    }
}
