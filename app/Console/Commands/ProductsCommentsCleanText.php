<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Comment;

/**
 * Class ProductsCommentsCleanText
 * @package App\Console\Commands
 */
class ProductsCommentsCleanText extends Command
{

    protected $signature = 'products:comments-clean-text';
    protected $description = 'Clean html tags from comments texts.';

    /**
     * @return void
     */
    public function handle(): void
    {
        $comments = Comment::get();

        $bar = $this->output->createProgressBar($comments->count());

        echo "\n";
        $bar->start();

        $s = ['&nbsp;', '&zwnj;', '&rlm;'];
        $r = [' ', ' ', ' '];

        // Clean all html tags from comments text
        foreach ($comments as $comment) {
            $comment->text = strip_tags($comment->text);
            $comment->text = str_replace($s, $r, $comment->text);
            $comment->timestamps = false;
            $comment->save();

            $bar->advance();
        }

        $bar->finish();
        echo "\n\n";
    }

}
