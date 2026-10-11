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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Mohanlalji & Sons');
            $table->string('tagline')->default('Royal Confectionery • Est. 1974');
            $table->string('logo')->default('logo.png');
            $table->string('phone')->default('+91 79471 46962');
            $table->string('whatsapp')->default('917947146962');
            $table->string('email')->default('contact@mohanlaljisons.com');
            $table->text('address')->nullable();
            $table->string('timing')->default('Mon - Sun: 09:00 AM – 10:00 PM');
            $table->text('about_text')->nullable();
            $table->string('instagram_link')->nullable()->default('https://www.instagram.com/mohanlaljisons');
            $table->string('facebook_link')->nullable()->default('https://www.facebook.com');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
