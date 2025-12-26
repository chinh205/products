<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Tạo bảng categories với đầy đủ các trường theo schema
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // INT [pk, increment] - ID danh mục
            
            $table->unsignedBigInteger('parent_id')->nullable(); // INT [note: "ID danh mục cha"]
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null');
            
            $table->string('icon', 255)->nullable(); // VARCHAR(255) [note: "Icon của danh mục"]
            
            $table->string('name', 100)->unique(); // VARCHAR(100) [unique, not null] - Tên danh mục (duy nhất)
            
            $table->string('slug', 100)->unique(); // VARCHAR(100) [unique, not null] - Đường dẫn danh mục
            
            $table->integer('ordinal')->default(0); // INT [default: 0] - Thứ tự hiển thị của danh mục
            
            $table->boolean('is_active')->default(true); // TINYINT(1) [note: "1 là danh mục đang hiển thị, 0 nếu ẩn"]
            
            $table->timestamps(); // created_at, updated_at - Thời gian tạo và cập nhật
            
            $table->softDeletes(); // deleted_at - Thời gian xóa mềm
            
            // Indexes để tối ưu query
            $table->index('parent_id');
            $table->index('is_active');
            $table->index('ordinal');
            $table->index(['parent_id', 'is_active']);
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};




