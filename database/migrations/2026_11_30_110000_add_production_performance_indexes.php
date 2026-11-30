<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('post')) {
            Schema::table('post', function (Blueprint $table) {
                if (! $this->hasIndex('post', 'idx_post_url')) {
                    $table->index('url', 'idx_post_url');
                }
                if (! $this->hasIndex('post', 'idx_post_pub_filter')) {
                    $table->index(['status_id', 'kategori_id', 'bahasa', 'id'], 'idx_post_pub_filter');
                }
            });
        }

        if (Schema::hasTable('menu')) {
            Schema::table('menu', function (Blueprint $table) {
                if (! $this->hasIndex('menu', 'idx_menu_tree_lookup')) {
                    $table->index(['type', 'parent', 'is_active', 'order'], 'idx_menu_tree_lookup');
                }
            });
        }

        if (Schema::hasTable('log')) {
            Schema::table('log', function (Blueprint $table) {
                if (! $this->hasIndex('log', 'idx_log_created_at')) {
                    $table->index('created_at', 'idx_log_created_at');
                }
                if (! $this->hasIndex('log', 'idx_log_user_created')) {
                    $table->index(['user_id', 'created_at'], 'idx_log_user_created');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('post')) {
            Schema::table('post', function (Blueprint $table) {
                if ($this->hasIndex('post', 'idx_post_url')) {
                    $table->dropIndex('idx_post_url');
                }
                if ($this->hasIndex('post', 'idx_post_pub_filter')) {
                    $table->dropIndex('idx_post_pub_filter');
                }
            });
        }

        if (Schema::hasTable('menu')) {
            Schema::table('menu', function (Blueprint $table) {
                if ($this->hasIndex('menu', 'idx_menu_tree_lookup')) {
                    $table->dropIndex('idx_menu_tree_lookup');
                }
            });
        }

        if (Schema::hasTable('log')) {
            Schema::table('log', function (Blueprint $table) {
                if ($this->hasIndex('log', 'idx_log_created_at')) {
                    $table->dropIndex('idx_log_created_at');
                }
                if ($this->hasIndex('log', 'idx_log_user_created')) {
                    $table->dropIndex('idx_log_user_created');
                }
            });
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $rows = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]);

        return ! empty($rows);
    }
};
