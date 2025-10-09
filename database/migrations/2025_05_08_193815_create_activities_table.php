<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up():void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path');;
            $table->string('cover_image')->nullable();
            $table->string('header_image')->nullable();
            $table->text('description')->nullable();
            $table->string('youtube_link')->nullable()->change();
            $table->string('instagram_link')->nullable()->change();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->string('youtube_link')->nullable(false)->change();
            $table->string('instagram_link')->nullable(false)->change();
            $table->dropColumn('header_image');

        });
    }
};
