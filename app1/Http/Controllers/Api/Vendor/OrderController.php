<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Exceptions\OrderException;
use App\Http\Controllers\Api\V2\Controller;
use App\Http\Requests\VendorOrderRequest;
use App\Services\VendorService;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Throwable;

class OrderController extends Controller
{
    protected $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    /**
     * @throws Throwable
     * @throws OrderException
     */
    public function store(VendorOrderRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            DB::transaction(function () use($request){
                $this->vendorService->processOrder($request);
            });
            return $this->vendorService->response();
        }catch (Exception $exception){
            return $this->failed($exception->getMessage());
        }
    }
}
