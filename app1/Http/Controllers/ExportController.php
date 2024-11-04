<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\BrandExport;
use App\Exports\UserExport;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    //
    public function exportproducts(){
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    public function exportbrands(){
        return Excel::download(new BrandExport, 'brands.xlsx');
    }
    public function exportusers(){
        return Excel::download(new UserExport, 'users.xlsx');
    }
}
