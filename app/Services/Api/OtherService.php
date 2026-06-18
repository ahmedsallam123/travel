<?php

namespace App\Services\Api;

use App\Http\Resources\BaseSubServiceResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\SubServiceResource;
use App\Models\ContactUs;
use App\Models\Service as ObjModel;
use App\Services\Admin\SubServiceService;
use App\Services\BaseService;

class OtherService extends BaseService
{

    public function __construct(ObjModel  $model,
    protected SubServiceService $subServiceService,
    protected ContactUs $contactUs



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
        $services = $this->subServiceService->model->apply()->with('media')->where('id', $id)->first();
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
