<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

route::get('/',[PortfolioController::class,'index']);

