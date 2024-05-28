<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            //
            $table->string('parent_category')->nullable();
            $table->string('sub_brand_id')->nullable();
            $table->string('company')->nullable();
            $table->string('item_code')->nullable();
            $table->string('item_short_name')->nullable();
            $table->string('new_trade')->nullable();
            $table->string('new_mrsp')->nullable();
            $table->string('old_cost')->nullable();
            $table->string('brand_code')->nullable();
            $table->string('old_trade')->nullable();
            $table->string('old_mrsp')->nullable();
            $table->string('principle_id')->nullable();
            $table->string('product_form_id')->nullable();
            $table->string('packing_form_id')->nullable();
            $table->string('pack_size_id')->nullable();
            $table->string('additional_code_id')->nullable();
            $table->string('ref_code')->nullable();
            $table->string('status')->nullable();
            $table->string('user_entry')->nullable();
            $table->string('user_modify')->nullable();
            $table->string('delivery')->nullable();
            $table->string('prescription')->nullable();
            $table->string('seller')->nullable();
            $table->string('packing_form_code')->nullable();
            $table->string('pack_sizes_code')->nullable();
            $table->string('sub_brand_code')->nullable();
            $table->string('additional_code')->nullable();
            $table->string('principal_code')->nullable();
            $table->string('parent_category_code')->nullable();
            $table->string('category_code')->nullable();
            $table->string('type_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
}
