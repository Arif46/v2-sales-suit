<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnClientStatusToAppointmentClientsTable extends Migration{

    public function up(){

        Schema::table('appointment_clients', function(Blueprint $table){

            $table->enum('client_status', [
                'Pending', 'Confirmed', 'Canceled'
            ])->after('appointment_status')->default('Pending');

        });

    }

    public function down(){
        
        Schema::table('appointment_clients', function(Blueprint $table){

            $table->dropColumn([
                'client_status'
            ]);

        });       

    }

}
