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
        Schema::create('artical_headers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Artical_id')->index()->constrained('articals');
            $table->string('name');
            $table->integer('order');
        });
        Schema::create('descriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artical_header_id')->index()->constrained('artical_headers');
            $table->longText('decsriptions');
            $table->string('type');
            $table->string('image')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artical_headers');
    }
};
