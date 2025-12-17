<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translation_key_locale', function (Blueprint $table) {
            $table->foreignId('translation_key_id')->constrained()->cascadeOnDelete();
            $table->foreignId('locale_id')->constrained()->cascadeOnDelete();
            $table->text('value')->fulltext();

            $table->unique(['translation_key_id', 'locale_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_key_locale');
    }
};
