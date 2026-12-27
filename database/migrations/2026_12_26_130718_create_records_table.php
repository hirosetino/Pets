<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('records', function (Blueprint $table) {
            $table->id()->comment('記録ID');
            $table->foreignId('pet_id')->comment('ペットID')->constrained('pets')->cascadeOnDelete();
            $table->foreignId('category_id')->comment('カテゴリID')->constrained('categories')->restrictOnDelete();
            $table->date('date')->comment('日付');
            $table->string('string_value')->nullable()->comment('string型の値');
            $table->integer('int_value')->nullable()->comment('int型の値');
            $table->decimal('decimal_value', 8, 2)->nullable()->comment('decimal型の値');
            $table->text('memo')->nullable()->comment('メモ');
            $table->string('img_path')->nullable()->comment('添付画像');
            $table->softDeletes();
            $table->timestamps();
            $table->comment('記録');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('records');
    }
};
