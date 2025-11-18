<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Thêm các index để tối ưu query performance
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Index cho parent_id (thường xuyên query để lấy danh mục con)
            if (!$this->indexExists('categories', 'categories_parent_id_index')) {
                $table->index('parent_id', 'categories_parent_id_index');
            }

            // Index cho is_active (thường xuyên filter theo trạng thái)
            if (!$this->indexExists('categories', 'categories_is_active_index')) {
                $table->index('is_active', 'categories_is_active_index');
            }

            // Index cho ordinal (sắp xếp theo thứ tự)
            if (!$this->indexExists('categories', 'categories_ordinal_index')) {
                $table->index('ordinal', 'categories_ordinal_index');
            }

            // Composite index cho parent_id + is_active (query danh mục con đang active)
            if (!$this->indexExists('categories', 'categories_parent_active_index')) {
                $table->index(['parent_id', 'is_active'], 'categories_parent_active_index');
            }

            // Index cho deleted_at (soft deletes)
            if (!$this->indexExists('categories', 'categories_deleted_at_index')) {
                $table->index('deleted_at', 'categories_deleted_at_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_parent_id_index');
            $table->dropIndex('categories_is_active_index');
            $table->dropIndex('categories_ordinal_index');
            $table->dropIndex('categories_parent_active_index');
            $table->dropIndex('categories_deleted_at_index');
        });
    }

    /**
     * Kiểm tra xem index đã tồn tại chưa
     */
    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $databaseName = $connection->getDatabaseName();

        $result = $connection->select(
            "SELECT COUNT(*) as count
             FROM information_schema.statistics
             WHERE table_schema = ?
             AND table_name = ?
             AND index_name = ?",
            [$databaseName, $table, $index]
        );

        return $result[0]->count > 0;
    }
};

