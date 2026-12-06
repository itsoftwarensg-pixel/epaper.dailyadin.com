<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('paper_id')->index();
            $table->foreignId('category_id');
            $table->string('attachment_path');
            $table->string('width');
            $table->unsignedTinyInteger('status')->default(1)->comment('1: active, 2: inactive');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['paper_id', 'category_id'], 'paper_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
