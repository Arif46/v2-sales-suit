<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeadReferencesTable extends Migration{

    public function up(){

        Schema::create('lead_references', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('lead_id')->unsigned();
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('department')->nullable();

            $table->string(
                'reference_source'
            )->comment(
                'Should be Eudcation, Work or General'
            );

            $table->string('organization');
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('country')->nullable();
            $table->integer('create_by')->unsigned()->nullable();
            $table->integer('edit_by')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('lead_references');

    }
}
