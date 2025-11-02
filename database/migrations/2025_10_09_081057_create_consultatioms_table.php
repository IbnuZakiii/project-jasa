<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_consultations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->string('project_type');
            $table->text('project_description');
            $table->decimal('budget', 10, 2)->nullable();
            $table->date('preferred_date')->nullable();
            $table->enum('timeframe', ['urgent', '1_month', '3_months', '6_months', 'flexible'])->default('flexible');
            $table->enum('status', ['new', 'contacted', 'scheduled', 'completed', 'cancelled'])->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};