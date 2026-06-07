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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title'); //post heading
            // $table->string('name'); //post author name you can give any name to this column like author, writer etc
            // $table->string('email'); //post author email you can give any name to this column like author_email, writer_email etc
            // $table->string('password'); //post author password you can give any name to this column like author_password, writer_password etc
            $table->text('body'); //post content you can give any name to this column like content, description, message etc
            $table->timestamps(); //created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
