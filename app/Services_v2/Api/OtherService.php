<?php

namespace App\Services_v2\Api;

use App\Http\Resources_v2\BaseSubServiceResource;
use App\Http\Resources_v2\ServiceResource;
use App\Http\Resources_v2\SubServiceResource;
use App\Models\ContactUs;
use App\Models\Service as ObjModel;
use App\Models\SubService;
use App\Services_v2\Admin\SubServiceService;
use App\Services_v2\BaseService;

class OtherService extends BaseService
{

    public function __construct(ObjModel  $model,
    protected SubServiceService $subServiceService,
    protected ContactUs $contactUs,
    protected SubService $subService



    )
    {
        parent::__construct($model);
    }

    public function getServices()
    {
        return $this->responseMsg('success', ServiceResource::collection($this->model->apply()->get()), 200);
    }

    public function getSubServices($request)
    {
        $services = $this->subServiceService->model->apply()->where('service_id',$request->service_id);
        if ($services ->count() == 0) {
            return $this->responseMsg('no data found', null, 404);
        }
        return $this->responseMsg('success', BaseSubServiceResource::collection($services->get()), 200);
    }

    public function getSubServicesDetails($id)
    {
        $services = $this->subService->apply()->with('media')->where('id', $id)->first();
        if (!$services) {
            return $this->responseMsg('no data found', null, 404);
        }
        return $this->responseMsg('success', new SubServiceResource($services), 200);
    }

    public function contactUs($data)
    {
        $data['user_id'] = auth('api')->id();
        $this->contactUs->create($data);
        return $this->responseMsg('Your message has been sent successfully', null, 200);
    }







}
