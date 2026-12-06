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
        Schema::create('page_maps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('page_id')->index();
            $table->double('x');
            $table->double('y');
            $table->double('w');
            $table->double('h');
            $table->double('ratio');
            $table->string('attachment_path')->nullable();
            $table->text('details')->nullable();
            $table->string('cropped_path');
            $table->tinyInteger('is_visible')->default(2)->comment('1: visible, 2: hidden');
            $table->foreignId('related_id')->index()->nullable();;
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_maps');
    }
};
