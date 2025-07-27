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
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100)->comment('タイトル');
            $table->string('description', 500)->nullable()->comment('詳細');
            $table->date('borrow_at')->comment('借用日');
            $table->date('repayment_at')->comment('返済日');
            $table->integer('amount')->comment('金額');
            $table->foreignId('landlord_id')->constrained('users')->comment('貸主ユーザーID');
            $table->foreignId('borrower_id')->nullable()->constrained('users')->comment('借人ユーザーID');
            $table->foreignId('event_id')->constrained('events')->comment('所属イベントID');
            $table->datetimes();
            $table->softDeletesDatetime();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
