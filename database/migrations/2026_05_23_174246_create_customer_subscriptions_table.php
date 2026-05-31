<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            // الخدمة مضمّنة مباشرة — لا تعتمد على جدول services
            $table->string('service_name');
            $table->string('service_type')->nullable();      // hosting, domain, maintenance …
            $table->text('description')->nullable();

            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('duration_months')->default(12);

            $table->enum('status', ['active','pending','expired','cancelled'])->default('active');
            $table->decimal('price', 15, 2)->default(0);
            $table->boolean('auto_renew')->default(false);
            $table->date('renewal_date')->nullable();

            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_subscriptions');
    }
};
