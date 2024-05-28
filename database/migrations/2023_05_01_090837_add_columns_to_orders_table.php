<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            //
            $table->string('company')->nullable();
            $table->string('masterorder_id')->nullable();
            $table->string('masterorder_date')->nullable();
            $table->string('delivery_mode')->nullable();
            $table->string('status')->nullable();
            $table->string('bank_charges')->nullable();
            $table->string('fed_charges')->nullable();
            $table->string('netamount')->nullable();
            $table->string('discount')->nullable();
            $table->string('adiscount1')->nullable();
            $table->string('adiscount2')->nullable();
            $table->string('adiscount3')->nullable();
            $table->string('delivery_charges')->nullable();
            $table->string('order_type')->nullable();
            $table->string('modifiedby')->nullable();
            $table->string('order_refno')->nullable();
            $table->string('promo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
}
