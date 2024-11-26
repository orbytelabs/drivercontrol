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
        //
        Schema::create('bank_accounts', function(Blueprint $table){
            $table->increments('bank_account_id');
            $table->string('bank_account_name')->nullable();
            $table->integer('bank_account_type');
            $table->float('bank_account_first_balance');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
            
            //foreignKey
            $table->integer('bank_id')->unsigned();
            $table->foreign('bank_id')->references('bank_id')->on('banks');


            $table->integer('user_id', false, true);
            $table->foreign('user_id')->references('user_id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
