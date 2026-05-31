<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── جدول أنواع الخدمات ──────────────────────────────────────
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // استضافة، دومين، صيانة…
            $table->text('description')->nullable();
            $table->decimal('default_price', 15, 2)->default(0);
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'yearly', 'one_time'])
                  ->default('yearly');
            $table->string('icon')->nullable();              // emoji أو اسم أيقونة
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // ── جدول اشتراكات العملاء ────────────────────────────────────
        Schema::create('customer_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'expired', 'cancelled', 'pending'])
                  ->default('active');
            $table->decimal('price', 15, 2)->default(0);    // السعر المتفق عليه
            $table->text('notes')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->timestamp('notified_at')->nullable();   // آخر مرة أُرسل فيها تنبيه
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_services');
        Schema::dropIfExists('services');
    }
};
