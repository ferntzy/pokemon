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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('cca3')->unique();           // 3-letter ISO code (best PK)
            $table->string('cca2')->nullable();         // 2-letter ISO
            $table->string('name_common')->index();
            $table->string('name_official')->nullable();
            $table->string('capital')->nullable();
            $table->string('region')->nullable();
            $table->string('subregion')->nullable();
            $table->integer('population')->nullable();
            $table->decimal('area', 15, 2)->nullable(); // km²
            $table->string('flag_png')->nullable();
            $table->string('flag_svg')->nullable();
            $table->boolean('independent')->nullable();
            $table->boolean('un_member')->nullable();
            $table->json('currencies')->nullable();     // store as JSON
            $table->json('languages')->nullable();
            $table->json('timezones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
