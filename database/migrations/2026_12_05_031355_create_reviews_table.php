
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Customer who writes the review
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Service being reviewed
            $table->foreignId('service_id')
                ->constrained()
                ->cascadeOnDelete();

            // Rating from 1 to 5 stars
            $table->unsignedTinyInteger('rating');

            // Customer's written feedback
            $table->text('comment')->nullable();

            $table->timestamps();

            // One review per customer for each service
            $table->unique(['user_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
