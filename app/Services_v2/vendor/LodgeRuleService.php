<?php

namespace App\Services_v2\vendor;

use App\Models\LodgeRule as ObjModel;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\LodgeService;


class LodgeRuleService extends BaseService
{
    protected string $folder = 'vendor/lodge_rule';
    protected string $route = 'lodgeRulesUpdate';
    protected string $bladeName = 'lodge_rules';


    public function __construct(ObjModel $objModel, protected LodgeService $lodgeService)
    {
        parent::__construct($objModel);
    }

    public function index()
    {
        $obj = $this->lodgeService->model->where('vendor_id', auth('vendor')->user()->id)->first();
        return view($this->folder . '.index', [
            'bladeName' => trns($this->bladeName),
            'route' => route($this->route, $obj->id ?? 0),
            'lodges' =>$this->lodgeService->model->where('vendor_id', auth('vendor')->user()->id)->get(),
            'obj' => $obj?->lodgesRule ?? null,
        ]);

    }





    public function update($data, $id)
    {
//        try {
            $obj = $this->model->where('lodge_id', $id)->first();

            if (!$obj) {
                $obj = $this->createData($data);
                return response()->json([
                    'status' => 200,
                    'message' => trns('Data created successfully.')
                ]);
            } else {
                $this->updateData($obj->id, $data);
                return response()->json([
                    'status' => 200,
                    'message' => trns('Data updated successfully.')
                ]);
            }
    }
    public function getLodge($id)
    {
        $lodge= $this->lodgeService->model->where('vendor_id', auth('vendor')->user()->id)->where('id', $id)->first();

        if (!$lodge) {
            return $this->responseMsg([
                'message' => trns('Lodge  not found.')
            ], 404);
        }

        $lodgeRule = $this->model->where('lodge_id', $id)->first();


        return $this->responseMsg([
            'check_in_from' => $lodgeRule->check_in_from??'',
            'check_in_to' => $lodgeRule->check_in_to??'',
            'check_out_from' => $lodgeRule->check_out_from??'',
            'check_out_to' => $lodgeRule->check_out_to??'',
            'rule' => $lodgeRule->rule??'',
        ], 200);
    }

}
