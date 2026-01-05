<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;

class PostSeeder extends Seeder
{
    public function run()
    {
        // Array of posts data
        $postsData = [
            [
                'title' => 'First Post',
                'body' => 'This is the content of the first post.',
            ],
            [
                'title' => 'Second Post',
                'body' => 'Here goes some interesting content for the second post.',
            ],
            [
                'title' => 'Third Post',
                'body' => 'Finally, this is the third post content example.',
            ],
        ];

        foreach ($postsData as $postData) {
            // Create post
            $post = Post::create($postData);

            // Add some comments for each post
            Comment::create([
                'post_id' => $post->id,
                'content' => 'This is a comment for ' . $post->title,
            ]);

            Comment::create([
                'post_id' => $post->id,
                'content' => 'Another comment for ' . $post->title,
            ]);
        }
    }
}
