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
        Schema::create('cred_card', function (Blueprint $table) {
            $table->id('cred_card_id');
            $table->float('cred_card_limit', 8,2, true);
            $table->float('cred_card_rotarytax', 3,2, true);
            $table->float('cred_card_latefee', 3,2, true);
            $table->integer('cred_card_dueday', false, true);
            $table->integer('cred_card_number');
            $table->date('cred_card_validity');
            $table->timestamps();
            $table->softDeletes();
            
            
            //foreign key
            $table->integer('bank_account_id', false, true);
            $table->foreign('bank_account_id')->references('bank_account_id')->on('bank_accounts');
            
            $table->integer('user_id', false, true);
            $table->foreign('user_id')->references('user_id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cred_card');
    }
};
