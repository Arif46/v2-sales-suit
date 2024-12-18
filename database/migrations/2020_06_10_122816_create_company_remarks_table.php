<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyRemarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('company_remarks')){
            Schema::create('company_remarks', function (Blueprint $table) {
                $table->increments('id');
                $table->longText('remarks')->nullable();
                $table->boolean('pin_status')->default(0);
                $table->integer('company_id')->unsigned();
                $table->integer('admin_id')->unsigned();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_remarks');
    }
}
