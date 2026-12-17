<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::connection('sqlite')->statement(<<<'SQL'
            CREATE VIRTUAL TABLE docs_search USING fts5(
                title, heading, examples, body, aliases,
                path UNINDEXED, category UNINDEXED, page UNINDEXED, route UNINDEXED
            )
            SQL);

        DB::connection('sqlite')->statement("CREATE VIRTUAL TABLE docs_vocabulary USING fts5vocab(docs_search, 'row')");
    }

    public function down(): void
    {
        DB::connection('sqlite')->statement('DROP TABLE IF EXISTS docs_vocabulary');
        DB::connection('sqlite')->statement('DROP TABLE IF EXISTS docs_search');
    }
};
