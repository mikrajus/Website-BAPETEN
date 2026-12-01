<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `post` MODIFY `image_news` TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `post` MODIFY `image_news` VARCHAR(255) NULL');
    }
};
