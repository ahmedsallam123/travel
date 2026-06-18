<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BusResource extends JsonResource
{
    protected $departureBusTime;
    protected $returnBusTime;

    public function __construct($resource, $departureBusTime = null, $returnBusTime = null )
    {
        parent::__construct($resource);
        $this->departureBusTime = $departureBusTime;
        $this->returnBusTime = $returnBusTime;
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'code' => $this->code,
            'plate_number' => $this->plate_number,
            'bus_model' => new BusModelResource($this->busModel),
            'busTimeInDeparture' => $this->departureBusTime ? BusTimeResource::collection($this->departureBusTime ) : null,
            'busTimeInReturn' => $this->returnBusTime ? BusTimeResource::collection($this->returnBusTime) : null,
        ];
    }
}
