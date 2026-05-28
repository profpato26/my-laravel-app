<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        \DB::table('site_settings')->insert([
            ['key' => 'whatsapp_number', 'value' => '+27622131095'],
            ['key' => 'logo', 'value' => 'logo.svg'],
            ['key' => 'favicon', 'value' => 'favicon.ico'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};