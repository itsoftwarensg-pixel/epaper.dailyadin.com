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
        Schema::table('page_maps', function (Blueprint $table) {
            // change details column from text to longText
            $table->longText('details')->nullable()->change();

            // add new column headline
            $table->text('headline')->nullable()->after('attachment_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_maps', function (Blueprint $table) {
            // rollback headline
            $table->dropColumn('headline');

            // rollback details to text
            $table->text('details')->nullable()->change();
        });
    }
};
