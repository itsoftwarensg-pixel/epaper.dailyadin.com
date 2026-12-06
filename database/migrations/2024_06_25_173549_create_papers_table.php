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
        Schema::create('papers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date')->index();
            $table->foreignId('edition_id')->index();
            $table->unsignedTinyInteger('is_published')->default(2)->comment('1: published, 2: unpublished');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['date', 'edition_id'], 'date_edition_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('papers');
    }
};
