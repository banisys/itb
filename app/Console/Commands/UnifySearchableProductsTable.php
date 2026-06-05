<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Class UnifySearchableProductsTable
 * @package App\Console\Commands
 */
class UnifySearchableProductsTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unify:searchable-products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'unify api_searchable_products table with products table';


    /**
     * @return void
     */
    public function handle(): void
    {
        $this->line('This command was deprecated!');
    }
}
