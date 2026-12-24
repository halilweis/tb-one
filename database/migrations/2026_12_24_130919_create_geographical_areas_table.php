
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geographical_areas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('geographical_areas')
                ->restrictOnDelete();

            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('type', 50);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['parent_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geographical_areas');
    }
};
