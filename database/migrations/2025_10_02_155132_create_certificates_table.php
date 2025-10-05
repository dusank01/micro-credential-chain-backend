<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->date('issued_at')->nullable();
            $table->text('learning_outcomes')->nullable();
            $table->text('prerequisites')->nullable();
            $table->string('duration')->nullable();
            $table->timestamps();
            $table->string('tokenURI')->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
