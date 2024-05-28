<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToDb extends Migration
{

    public function up()
    {
//        Schema::table('cities', function (Blueprint $table) {
//            $table->integer('country_id')->after('name')->unsigned();
//            $table->string('code', 20)->after('name')->nullable();
//        });

//        Schema::table('users', function (Blueprint $table) {
//            $table->integer('area_id')->unsigned()->after('address')->nullable();
//            $table->integer('city_id')->unsigned()->after('address')->nullable();
//            $table->integer('province_id')->unsigned()->after('address')->nullable();
//            $table->integer('country_id')->unsigned()->after('address')->nullable();
//            $table->bigInteger('user_code')->after('id')->nullable();
//            $table->date('birthday')->after('remaining_uploads')->nullable();
//            $table->date('joining_date')->after('remaining_uploads')->nullable();
//            $table->date('date_entry')->after('remaining_uploads')->nullable();
//            $table->string('fax', 50)->after('remaining_uploads')->nullable();
//            $table->longText('temp_key')->after('remaining_uploads')->nullable();
//            $table->dateTimeTz('key_date')->after('remaining_uploads')->nullable();
//            $table->string('user_company_name', 300)->after('remaining_uploads')->nullable();
//            $table->string('user_company_nick', 200)->after('remaining_uploads')->nullable();
//            $table->string('cnic', 20)->after('remaining_uploads')->nullable();
//                $table->smallInteger('gender')->after('remaining_uploads')->nullable();
//            $table->string('r_code', 20)->after('remaining_uploads')->nullable();
//            $table->string('firebase_token_ios', 500)->after('remaining_uploads')->nullable();
//            $table->longText('firebase_token_android')->after('remaining_uploads')->nullable();
//        });

//                Schema::table('categories', function (Blueprint $table) {
//                    $table->boolean('status')->after('meta_description')->nullable()->default(1);
//                });

            Schema::table('products', function (Blueprint $table) {
                $table->bigInteger('item_code')->nullable();
                $table->string('type', 100)->nullable();
                $table->string('principle', 800)->nullable();
                $table->double('trade_price', 20, 2)->after('purchase_price')->nullable();
                $table->double('old_trade_price', 20, 2)->after('purchase_price')->nullable();
                $table->double('old_unit_price', 20, 2)->after('purchase_price')->nullable();
                $table->double('old_purchase_price', 20, 2)->after('purchase_price')->nullable();
            });
    }
}
