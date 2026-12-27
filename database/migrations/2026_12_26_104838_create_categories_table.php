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
        Schema::create('categories', function (Blueprint $table) {
            $table->id()->comment('カテゴリID');
            $table->string('name')->comment('名称');
            $table->enum('type', ['string', 'int', 'decimal'])->comment('入力の型');
            $table->string('unit')->nullable()->comment('入力欄の単位');
            $table->string('icon_path')->nullable()->comment('アイコン');
            $table->softDeletes();
            $table->timestamps();
            $table->comment('カテゴリ');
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
