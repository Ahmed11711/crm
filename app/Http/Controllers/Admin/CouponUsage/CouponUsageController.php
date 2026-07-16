<?php

namespace App\Http\Controllers\Admin\CouponUsage;

use App\Repositories\CouponUsage\CouponUsageRepositoryInterface;
use App\Http\Controllers\BaseController\BaseController;
use App\Http\Requests\Admin\CouponUsage\CouponUsageStoreRequest;
use App\Http\Requests\Admin\CouponUsage\CouponUsageUpdateRequest;
use App\Http\Resources\Admin\CouponUsage\CouponUsageResource;

class CouponUsageController extends BaseController
{
    public function __construct(CouponUsageRepositoryInterface $repository)
    {
        parent::__construct();

        $this->initService(
            repository: $repository,
            collectionName: 'CouponUsage'
        );

        $this->storeRequestClass = CouponUsageStoreRequest::class;
        $this->updateRequestClass = CouponUsageUpdateRequest::class;
        $this->resourceClass = CouponUsageResource::class;
    }
}
