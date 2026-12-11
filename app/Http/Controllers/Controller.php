<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

/** Base controller. Extends Laravel's routing controller so laravel/ui auth controllers can call ->middleware(). */
abstract class Controller extends BaseController
{
    //
}
