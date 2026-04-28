<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            ['groups' => 'image',   'options' => 'favicon',     'value' => ''],
            ['groups' => 'image',   'options' => 'logo',        'value' => ''],
            ['groups' => 'general', 'options' => 'web_keyword', 'value' => ''],
        ];

        foreach ($rows as $row) {
            if (! DB::table('settings')->where('options', $row['options'])->exists()) {
                DB::table('settings')->insert(array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('options', ['favicon', 'logo', 'web_keyword'])->delete();
    }
};
