<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('m_user', function (Blueprint $table) {
    $table->increments('p_user_id');
    $table->string('user_name');
    $table->string('email')->unique();
    $table->string('password');
    $table->string('role')->default('user');

    $table->unsignedInteger('created_by')->nullable();
    $table->unsignedInteger('updated_by')->nullable();

    $table->timestamps();
});

Schema::table('m_user', function (Blueprint $table) {
    $table->foreign('created_by')
          ->references('p_user_id')->on('m_user')
          ->onDelete('set null');
    $table->foreign('updated_by')
          ->references('p_user_id')->on('m_user')
          ->onDelete('set null');
});

    }

    public function down(): void
    {
        Schema::table('m_user', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
        });

        Schema::dropIfExists('m_user');
    }
};
