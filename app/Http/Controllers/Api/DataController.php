<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StatusName;
use App\Models\Products;

class DataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getStatusName()
    {
       return  StatusName::all();
    }

    public function getProductData()
    {
       return  Products::all();
    }


}
