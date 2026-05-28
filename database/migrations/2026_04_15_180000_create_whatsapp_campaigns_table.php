<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('campaign_name');
            $table->text('message');
            $table->integer('total_recipients');
            $table->decimal('total_cost', 10, 2);
            $table->integer('sent_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->enum('status', ['draft', 'processing', 'completed', 'failed'])->default('completed');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('whatsapp_recipients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->string('phone_number');
            $table->string('status')->default('pending');
            $table->text('response')->nullable();
            $table->timestamps();
            $table->foreign('campaign_id')->references('id')->on('whatsapp_campaigns')->onDelete('cascade');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('whatsapp_gateway')->nullable()->after('service_type');
            $table->text('whatsapp_api_key')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_recipients');
        Schema::dropIfExists('whatsapp_campaigns');
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_gateway', 'whatsapp_api_key']);
        });
    }
};