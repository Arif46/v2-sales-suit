<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnTimezoneToAppointmentsTable extends Migration{

    public function up(){

        Schema::table('appointments', function(Blueprint $table){
            $table->string('timezone')->after('length')->nullable();
        });

    }

    public function down(){
        
        Schema::table('appointments', function(Blueprint $table){

            $table->dropColumn([
                'timezone'
            ]);

        });       

    }

}
