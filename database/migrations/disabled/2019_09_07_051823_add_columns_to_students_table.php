<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToStudentsTable extends Migration{

    public function up(){

        Schema::table('students', function (Blueprint $table) {
            $table->string('pin_number')->after('password')->nullable();
            $table->boolean('password_updated')->after('pin_number')->default(false);
            $table->integer('login_record_id')->unsigned()->after('lead_id')->nullable();
        });

    }


    public function down(){

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'pin_number',
                'password_updated',
                'login_record_id'
            ]);
        });

    }

}
