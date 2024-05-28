<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProductStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_stocks', function (Blueprint $table) {
            //
            $table->string('company')->nullable();
            $table->string('ref_code')->nullable();
            $table->string('status')->nullable();
            $table->string('user_entry')->nullable();
            $table->string('user_modify')->nullable();
            $table->string('modify_date')->nullable();
            $table->string('type_code')->nullable();
            $table->string('new_mrsp')->nullable();
            $table->string('old_cost')->nullable();
            $table->string('old_trade')->nullable();
            $table->string('old_mrsp')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_stocks', function (Blueprint $table) {
            //
        });
    }
}
