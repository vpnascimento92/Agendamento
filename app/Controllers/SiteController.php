<?php

namespace App\Controllers;

use App\Models\AgendaModel;
use App\Models\ProfissionalModel;

class SiteController extends BaseController
{
    public function flutter()
    {
        return view('flutter/index');
    }
}
 