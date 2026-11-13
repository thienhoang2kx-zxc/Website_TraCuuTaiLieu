
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportTicketController;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::resource('tickets', SupportTicketController::class); //Route::resource tự tạo đường dẫn tương ứng với 7 hàm trong Controller :v
