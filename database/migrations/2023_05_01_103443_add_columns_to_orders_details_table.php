<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToOrdersDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('company')->nullable();
            $table->string('masterorder_id')->nullable();
            $table->string('ch_item')->nullable();
            $table->string('masterorder_date')->nullable();
            $table->string('discount')->nullable();
            $table->string('adiscount1')->nullable();
            $table->string('adiscount2')->nullable();
            $table->string('adiscount3')->nullable();
            $table->string('delivery_charges')->nullable();
            $table->string('order_type')->nullable();
            $table->string('modifiedby')->nullable();
            $table->string('depotcode')->nullable();
            $table->string('old_order_id')->nullable();
            $table->string('promo')->nullable();
            $table->string('msrp_new')->nullable(); 
            $table->string('msrp_old')->nullable(); 
            $table->string('new_cost')->nullable(); 
            $table->string('presciption_img')->nullable(); 
            $table->string('sell_category')->nullable(); 
            $table->string('old_product_id')->nullable(); 
            $table->string('sell_category')->nullable(); 
            $table->string('user_id')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_details', function (Blueprint $table) {
            //
        });
    }
}
