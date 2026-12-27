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
        Schema::create('pets', function (Blueprint $table) {
            $table->id()->comment('ペットID');
            $table->foreignId('user_id')->comment('ユーザーID')->constrained('users');
            $table->string('name')->comment('名前');
            $table->string('detail')->nullable()->comment('詳細（種類など）');
            $table->enum('sex', ['男の子', '女の子'])->comment('性別');
            $table->date('birthday')->comment('誕生日');
            $table->string('icon_path')->nullable()->comment('アイコン');
            $table->softDeletes();
            $table->timestamps();
            $table->comment('ペット');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
