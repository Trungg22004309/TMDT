<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            static::saveLog($model, 'CREATE');
        });

        static::updated(function ($model) {
            static::saveLog($model, 'UPDATE');
        });

        static::deleted(function ($model) {
            static::saveLog($model, 'DELETE');
        });
    }

    protected static function saveLog($model, $action)
    {
        // 1. TÌM USER_ID THÔNG MINH ĐỂ CHỐNG VÒNG LẶP VÔ TẬN
        $userId = null;
        
        // Nếu Model hiện tại đang được log CHÍNH LÀ Model User (hoặc tbl_dangky)
        if (get_class($model) === \App\Models\User::class) {
            // Lấy luôn ID của chính đối tượng User đang được xử lý
            $userId = $model->getKey(); 
        } else {
            // Nếu là các Model khác (Review, Product...), gọi Auth::id() bình thường và an toàn
            $userId = Auth::id();
        }

        $oldValues = null;
        $newValues = null;

        if ($action === 'CREATE') {
            $newValues = $model->getAttributes();
        } 
        elseif ($action === 'UPDATE') {
            $oldValues = array_intersect_key($model->getOriginal(), $model->getChanges());
            $newValues = $model->getChanges();
            
            // Nếu không có trường nào thực sự thay đổi (chỉ bấm nút mà không sửa gì), thoát ra luôn không lưu log rác
            if (empty($newValues)) {
                return;
            }
        } 
        elseif ($action === 'DELETE') {
            $oldValues = $model->getOriginal();
        }

        // Loại bỏ trường mật khẩu ra khỏi Log để đảm bảo an toàn thông tin (Hacker xem log cũng không thấy mật khẩu)
        if (isset($oldValues['matkhau'])) $oldValues['matkhau'] = '********';
        if (isset($newValues['matkhau'])) $newValues['matkhau'] = '********';

        // Ghi vào bảng activity_logs
        ActivityLog::create([
            'user_id'      => $userId, 
            'action'       => $action,
            'subject_type' => get_class($model),
            'subject_id'   => $model->getKey(),
            'old_values'   => $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
            'new_values'   => $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }
}