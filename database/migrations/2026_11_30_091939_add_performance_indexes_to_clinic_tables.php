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
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasIndex('bookings', 'idx_bookings_doctor_date_status')) {
                $table->index(['doctor_id', 'booking_date', 'status'], 'idx_bookings_doctor_date_status');
            }
            if (! Schema::hasIndex('bookings', 'idx_bookings_patient_status')) {
                $table->index(['patient_id', 'status'], 'idx_bookings_patient_status');
            }
            if (! Schema::hasIndex('bookings', 'idx_bookings_payment_status')) {
                $table->index('payment_status', 'idx_bookings_payment_status');
            }
        });

        Schema::table('queues', function (Blueprint $table) {
            if (! Schema::hasIndex('queues', 'idx_queues_date_status')) {
                $table->index(['queue_date', 'status'], 'idx_queues_date_status');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasIndex('payments', 'idx_payments_status_paid_at')) {
                $table->index(['status', 'paid_at'], 'idx_payments_status_paid_at');
            }
            if (! Schema::hasIndex('payments', 'idx_payments_invoice_number')) {
                $table->index('invoice_number', 'idx_payments_invoice_number');
            }
        });

        Schema::table('obats', function (Blueprint $table) {
            if (! Schema::hasIndex('obats', 'idx_obats_active_name')) {
                $table->index(['is_active', 'nama_obat'], 'idx_obats_active_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasIndex('bookings', 'idx_bookings_patient_status')) {
                $table->dropIndex('idx_bookings_patient_status');
            }
            if (Schema::hasIndex('bookings', 'idx_bookings_payment_status')) {
                $table->dropIndex('idx_bookings_payment_status');
            }
        });

        Schema::table('queues', function (Blueprint $table) {
            if (Schema::hasIndex('queues', 'idx_queues_date_status')) {
                $table->dropIndex('idx_queues_date_status');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasIndex('payments', 'idx_payments_status_paid_at')) {
                $table->dropIndex('idx_payments_status_paid_at');
            }
            if (Schema::hasIndex('payments', 'idx_payments_invoice_number')) {
                $table->dropIndex('idx_payments_invoice_number');
            }
        });

        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasIndex('obats', 'idx_obats_active_name')) {
                $table->dropIndex('idx_obats_active_name');
            }
        });
    }
};
