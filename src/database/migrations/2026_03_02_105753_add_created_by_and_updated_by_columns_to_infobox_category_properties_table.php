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
        Schema::table('infobox_category_properties', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('infobox_category_properties', function (Blueprint $table) {
            $table->dropForeign('infobox_category_properties_created_by_foreign');
            $table->dropColumn('created_by');
            $table->dropForeign('infobox_category_properties_updated_by_foreign');
            $table->dropColumn('updated_by');
        });
    }
};
