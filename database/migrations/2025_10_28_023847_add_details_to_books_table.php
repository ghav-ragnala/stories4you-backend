<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->float('rating', 2, 1)->default(0)->after('genre');
            $table->integer('readers')->default(0)->after('rating');
            $table->string('status')->default('ongoing')->after('readers'); 
            $table->integer('chapters')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([ 'rating', 'readers', 'status', 'chapters']);
        });
    }
};
