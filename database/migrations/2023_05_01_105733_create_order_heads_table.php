<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderHeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_heads', function (Blueprint $table) {
            $table->id();
            $table->string('company')->nullable();
            $table->string('masterorder_id')->nullable();
            $table->string('order_status')->nullable();
            $table->string('netamount')->nullable();
            $table->string('pharma_approved')->nullable();
            $table->string('ch_item')->nullable();
            $table->string('masterorder_date')->nullable();
            $table->string('del_date')->nullable();
            $table->string('user_id')->nullable();
            $table->string('discount')->nullable();
            $table->string('sz_invoice')->nullable();
            $table->string('sz_invoice_value')->nullable();
            $table->string('warehouse')->nullable();
            $table->string('total_packets')->nullable();
            $table->string('adiscount1')->nullable();
            $table->string('adiscount2')->nullable();
            $table->string('adiscount3')->nullable();
            $table->string('delivery_charges')->nullable();
            $table->string('order_type')->nullable();
            $table->string('modifiedby')->nullable();
            $table->string('depotcode')->nullable();
            $table->string('payment_mode')->nullable();
            $table->string('deleveey_mode')->nullable();
            $table->string('old_order_id')->nullable();
            $table->string('promo')->nullable();
            $table->string('msrp_new')->nullable(); 
            $table->string('msrp_old')->nullable(); 
            $table->string('new_cost')->nullable(); 
            $table->string('presciption_img')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_heads');
    }
}
