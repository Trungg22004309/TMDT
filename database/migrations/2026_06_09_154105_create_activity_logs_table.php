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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id')->nullable(); // Ai làm (Null nếu là hệ thống khách)
        $table->string('action');                         // Hành động: CREATE, UPDATE, DELETE
        $table->string('subject_type');                   // Tên bảng/Model bị tác động
        $table->unsignedBigInteger('subject_id');         // ID của dòng bị tác động
        $table->text('old_values')->nullable();           // Dữ liệu cũ (dùng cho UPDATE/DELETE)
        $table->text('new_values')->nullable();           // Dữ liệu mới (dùng cho CREATE/UPDATE)
        $table->timestamps();                             // Thời gian tạo log (ngaydanhgia/ngaytao)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
