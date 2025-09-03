<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roxoe_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('roxoe_menus')->onDelete('cascade');
            $table->string('text');
            $table->string('link');
            $table->boolean('is_blank')->default(0);
            $table->string('alt')->nullable();
            $table->json('data')->nullable();
            $table->string('class')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('roxoe_menu_items');
    }
};
