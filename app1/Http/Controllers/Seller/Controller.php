<?php

namespace App\Http\Controllers\Seller;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function sellerPermissions($permission):bool
    {
        if(isset(Auth::user()->seller)){
            if(in_array($permission, $this->sellerModules(Auth::user()->seller->type))) {
                return true;
            }
        }
        abort(404);
    }

    public function sellerModules($type):array
    {
        $res = [];
        if($type == 'FMCG'){
            $res = [
                'add-fmcg-products'
            ];
        }elseif($type == 'BRAND'){
            $res = [
                'add-products'
            ];
        }elseif($type == 'BOTH'){
            $res = [
                'add-products',
                'add-fmcg-products'
            ];
        }
        if(is_null(Auth::user()->seller->parent_id)){
            $res[] = 'sub-sellers';
        }
        return $res;
    }
}
