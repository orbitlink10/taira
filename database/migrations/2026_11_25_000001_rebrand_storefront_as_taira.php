<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceBrand('Tawa', 'Taira', 'tawa.co.ke', 'taira.co.ke');
    }

    public function down(): void
    {
        $this->replaceBrand('Taira', 'Tawa', 'taira.co.ke', 'tawa.co.ke');
    }

    private function replaceBrand(string $from, string $to, string $oldDomain, string $newDomain): void
    {
        // Update public copy only; retain product data, contacts and dashboard settings.
        foreach ([
            'options' => ['option_value'],
            'pages' => ['title', 'content', 'description', 'meta_title', 'meta_description'],
            'categories' => ['meta_title', 'meta_description', 'seo_content'],
            'brands' => ['meta_title', 'meta_description', 'description'],
            'products' => ['meta_title', 'meta_description'],
        ] as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }
                DB::table($table)->where(function ($query) use ($column, $from, $oldDomain) {
                    $query->where($column, 'like', '%'.$from.'%')->orWhere($column, 'like', '%'.$oldDomain.'%');
                })->orderBy('id')->each(function ($row) use ($table, $column, $from, $to, $oldDomain, $newDomain) {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => str_replace([$from, $oldDomain], [$to, $newDomain], $row->{$column}),
                    ]);
                });
            }
        }
    }
};
