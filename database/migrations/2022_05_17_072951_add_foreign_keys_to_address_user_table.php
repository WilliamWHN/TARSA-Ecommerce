<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignKeysToAddressUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('address_user', function (Blueprint $table) {
            $table->foreign(['address_id'], 'fk_Users_has_Addresses_Addresses1')->references(['id'])->on('addresses')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['user_id'], 'fk_Users_has_Addresses_Users')->references(['id'])->on('users')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('address_user', function (Blueprint $table) {
            $table->dropForeign('fk_Users_has_Addresses_Addresses1');
            $table->dropForeign('fk_Users_has_Addresses_Users');
        });
    }
}
