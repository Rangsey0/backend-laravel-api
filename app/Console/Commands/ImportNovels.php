<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Novel;
use App\Models\Chapter;
use App\Models\Genre;

class ImportNovels extends Command
{
    protected $signature = 'import:novels';
    protected $description = 'Import novels from JSON file';

    public function handle()
    {
        $path = storage_path('app/data/novels.json');

        if (!File::exists($path)) {
            $this->error('novels.json not found!');
            return;
        }

        $data = json_decode(File::get($path), true);

        foreach ($data as $item) {

            // Create Novel
            $novel = Novel::updateOrCreate(
                ['title' => $item['title']],
                [
                    'author' => $item['author'],
                    'description' => $item['description'],
                    'cover' => $item['cover'],
                    'views' => $item['views'],
                    'rating' => $item['rating'],
                    'is_popular' => $item['isPopular'],
                    'updated_at' => $item['updatedAt'],
                ]
            );

            // Genres
            $genreIds = [];
            foreach ($item['genre'] as $genreName) {
                $genre = Genre::firstOrCreate(['name' => $genreName]);
                $genreIds[] = $genre->id;
            }
            $novel->genres()->sync($genreIds);

            // Chapters
            foreach ($item['chapters'] as $index => $chapterData) {
                Chapter::updateOrCreate(
                    [
                        'novel_id' => $novel->id,
                        'chapter_number' => $index + 1
                    ],
                    [
                        'title' => $chapterData['title'],
                        'content' => $chapterData['content']
                    ]
                );
            }
        }

        $this->info('✅ Novels imported successfully!');
    }
}
