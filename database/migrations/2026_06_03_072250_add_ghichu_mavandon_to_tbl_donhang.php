<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tbl_donhang', function (Blueprint $table) {
            $table->text('ghichu')->nullable()->after('trangthai');
            $table->string('mavandon', 100)->nullable()->after('ghichu');
        });
    }
    
    public function down()
    {
        Schema::table('tbl_donhang', function (Blueprint $table) {
            $table->dropColumn(['ghichu','mavandon']);
        });
    }
};
