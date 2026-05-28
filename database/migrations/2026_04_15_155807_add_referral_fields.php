<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code')->unique()->nullable()->after('balance');
            $table->unsignedBigInteger('referred_by')->nullable()->after('referral_code');
            $table->decimal('referral_earnings', 10, 2)->default(0)->after('referred_by');
            $table->integer('referral_count')->default(0)->after('referral_earnings');
            $table->foreign('referred_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('referral_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('bonus_percentage', 5, 2)->default(10)->comment('Percentage of deposit amount given as bonus');
            $table->decimal('referrer_bonus', 10, 2)->default(5)->comment('Fixed amount for referrer per referral');
            $table->decimal('referee_bonus', 10, 2)->default(5)->comment('Fixed amount for new user sign up');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referred_by']);
            $table->dropColumn(['referral_code', 'referred_by', 'referral_earnings', 'referral_count']);
        });
        Schema::dropIfExists('referral_settings');
    }
};