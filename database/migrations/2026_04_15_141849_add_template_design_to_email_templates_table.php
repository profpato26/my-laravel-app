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
        Schema::table('email_templates', function (Blueprint $table) {
            $table->string('template_category')->default('general');
            $table->string('background_color')->default('#ffffff');
            $table->string('header_color')->default('#1a237e');
            $table->string('body_color')->default('#333333');
            $table->string('button_color')->default('#00d2ff');
            $table->string('button_text_color')->default('#ffffff');
            $table->string('font_family')->default('Poppins, sans-serif');
            $table->text('header_image')->nullable();
            $table->text('footer_text')->nullable();
            $table->string('layout')->default('simple');
            $table->boolean('is_default')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_templates', function (Blueprint $table) {
            $table->dropColumn([
                'template_category', 'background_color', 'header_color', 'body_color',
                'button_color', 'button_text_color', 'font_family', 'header_image',
                'footer_text', 'layout', 'is_default'
            ]);
        });
    }
};
