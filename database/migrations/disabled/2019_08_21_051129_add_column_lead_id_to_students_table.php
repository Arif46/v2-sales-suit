<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnLeadIdToStudentsTable extends Migration{

    public function up(){
        Schema::table('students', function (Blueprint $table) {
            $table->integer('lead_id')->unsigned()->after('status')->nullable();
        });
    }


    public function down(){
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('lead_id');
        });
    }

}
