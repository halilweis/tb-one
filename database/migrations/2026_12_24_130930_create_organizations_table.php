
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('organizations')
                ->restrictOnDelete();

            $table->foreignId('organization_type_id')
                ->constrained('organization_types')
                ->restrictOnDelete();

            $table->foreignId('geographical_area_id')
                ->nullable()
                ->constrained('geographical_areas')
                ->restrictOnDelete();

            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('short_name')->nullable();

            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
