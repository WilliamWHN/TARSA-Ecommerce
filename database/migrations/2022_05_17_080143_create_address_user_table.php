<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('address_user', function (Blueprint $table) {
            $table->integer('user_id')
                ->index('fk_Users_has_Addresses_Users_idx');
            $table->integer('address_id')
                ->index('fk_Users_has_Addresses_Addresses1_idx');
            $table->tinyInteger('isBilling');
            $table->tinyInteger('isPayment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('address_user');
    }
}
