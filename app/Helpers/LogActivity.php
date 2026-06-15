<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;


function logActivity($description, $status = 'success')
{
    ActivityLog::create([
        'user_id' => Auth::id(),
        'description' => $description,
        'status' => $status,
    ]);
}
