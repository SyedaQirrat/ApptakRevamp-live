<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('company_code', 300)->nullable();
            $table->string('user_code', 300)->nullable();
            $table->string('vendor_ref', 300)->nullable();
            $table->string('first_name', 300)->nullable();
            $table->string('middle_name', 300)->nullable();
            $table->string('last_name', 300)->nullable();
            $table->string('birthday', 300)->nullable();
            $table->string('gender', 300)->nullable();
            $table->string('shipping_address', 300)->nullable();
            $table->string('billing_address', 300)->nullable();
            $table->string('joining_date', 300)->nullable();
            $table->string('status', 300)->nullable();
            $table->string('date_entry', 300)->nullable();
            $table->string('fax', 300)->nullable();
            $table->string('area', 300)->nullable();
            $table->string('temp_key', 300)->nullable();
            $table->string('key_date', 300)->nullable();
            $table->string('user_company_name', 300)->nullable();
            $table->string('user_company_nick', 300)->nullable();
            $table->string('location', 300)->nullable();
            $table->string('update_on', 300)->nullable();
            $table->string('cnic', 300)->nullable();
            $table->string('r_code', 300)->nullable();
            $table->string('firebase_token_ios', 300)->nullable();
            $table->string('firebase_token_android', 300)->nullable();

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
        Schema::dropIfExists('customers');
    }
}
