<?php

namespace App\Http\Controllers_v2;

use App\Traits\FirebaseNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use FirebaseNotification;
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
