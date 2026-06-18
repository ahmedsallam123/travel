<?php

namespace App\Services_v2\Api;

use App\Models\Bus;
use App\Models\Lodge;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Suitcase;
use Faker\Provider\Base;
use App\Models\Restaurant;
use App\Models\SubService;
use App\Models\Notification;
use App\Models\Organization;
use App\Services_v2\BaseService;
use App\Models\User as ObjModel;
use App\Services_v2\Admin\CityService;
use App\Http\Resources_v2\CityResource;
use App\Http\Resources_v2\HomeResource;
use App\Http\Resources_v2\LodgeResource;
use App\Services_v2\Admin\ModuleService;
use App\Services_v2\Admin\CountryService;
use App\Http\Resources_v2\CompanyResource;
use App\Http\Resources_v2\CountryResource;
use App\Http\Resources_v2\BaseLodgeResource;
use App\Http\Resources_v2\RestaurantResource;
use App\Http\Resources_v2\SubServiceResource;
use App\Http\Resources_v2\OrganizationResource;
use App\Http\Resources_v2\SuitcaseDetailResource;
use App\Http\Resources_v2\SuitcaseResource;

class HomeScreenService extends BaseService
{

    public function __construct(
        ObjModel  $model,
        protected Notification  $notification,
        protected Offer         $offer,
        protected Suitcase      $suitcase,
        protected ModuleService $moduleService,
        protected Lodge         $lodge,
        protected Bus           $bus,
        protected Restaurant    $restaurant,
        protected Organization  $organization,
        protected SubService    $subService,
        protected Company       $company,
        protected CityService $cityService,
        protected CountryService $countryService

    ) {
        parent::__construct($model);
    }



    public function home()

    {

        $data = [
            'modules' => $this->modules(6),
            'reservation_modules' => $this->modules(5),

            'offers' => $this->offers(),
            'suitcases' => $this->suitcases(),
        ];

        return $this->responseMsg('data fetch successfully', new HomeResource($data));
    }

    protected function notifications()
    {
        return $this->model->notifications()->where('seen', 0)->count();
    }

    public function offers()
    {

        return $this->offer->where('status', 1)
            ->where('from', '<=', now())
            ->where('to', '>=', now())
            ->get();
    }

    protected function suitcases()
    {
        return $this->suitcase
            ->where('status', 1)
            ->whereHas('suitcaseTripDates', function ($query) {
                $query->where('from', '>=', now()->format('Y-m-d'))
                    ->whereColumn('used', '<', 'subscriber_count');
            })
            ->take(3)
            ->get();
    }

    public function modules($id)
    {
        return $this->moduleService->model->whereNot('id', $id)->get();
    }


    public function homeFilter($data)
    {
        $moduleId = $data->query('module_id');
        $search = $data->query('search');

        switch ($moduleId) {
            case 1:
                return $this->searchLodges($search);
            case 2:
                return $this->searchCompanies($search);
            case 3:
                return $this->searchRestaurants($search);
            case 4:
                return $this->searchOrganizations($search);
            case 5:
                return $this->searchSubServices($search);
            default:
                return $this->responseMsg('no data found', null);
        }
    }

    protected function searchLodges($search)
    {
        $lodge = $this->lodge->where('name->' . app()->getLocale(), 'like', "%$search%")->get();

        return $lodge->count() > 0
            ? $this->responseMsg('data fetch successfully', BaseLodgeResource::collection($lodge))
            : $this->responseMsg('no data found', null);
    }

    protected function searchCompanies($search)
    {
        $buses = $this->company->where('name->' . app()->getLocale(), 'like', "%$search%")->get();
        return $buses->count() > 0
            ? $this->responseMsg('data fetch successfully', CompanyResource::collection($buses))
            : $this->responseMsg('no data found', null);
    }

    protected function searchRestaurants($search)
    {
        $restaurants = $this->restaurant->where('name->' . app()->getLocale(), 'like', "%$search%")->get();
        return $restaurants->count() > 0
            ? $this->responseMsg('data fetch successfully', RestaurantResource::collection($restaurants))
            : $this->responseMsg('no data found', null);
    }

    protected function searchOrganizations($search)
    {
        $organizations = $this->organization->where('name->' . app()->getLocale(), 'like', "%$search%")->get();
        return $organizations->count() > 0
            ? $this->responseMsg('data fetch successfully', OrganizationResource::collection($organizations))
            : $this->responseMsg('no data found', null);
    }

    protected function searchSubServices($search)
    {
        $other = $this->subService->where('title', 'like', "%$search%")->get();
        return $other->count() > 0
            ? $this->responseMsg('data fetch successfully', SubServiceResource::collection($other))
            : $this->responseMsg('no data found', null);
    }

    public function getCities()
    {

        $cities = $this->cityService->getAll();

        return $this->responseMsg('data fetch successfully', CityResource::collection($cities));
    }

    public function getCountries()
    {
        $countries = $this->countryService->getAll();
        return $this->responseMsg('data fetch successfully', CountryResource::collection($countries));
    }


    public function getSuitcases()
    {
        $suitcases = $this->suitcase
            ->where('status', 1)
            ->whereHas('suitcaseTripDates', function ($query) {
                $query->where('from', '>=', now()->format('Y-m-d'))
                    ->whereColumn('used', '<', 'subscriber_count');
            })
            ->get();

        return $this->responseMsg('data fetch successfully', SuitcaseResource::collection($suitcases));
    }

    public function getSuitcasesDetails($id)
    {
        $suitcase = $this->suitcase->find($id);

        if (!$suitcase) {
            return $this->responseMsg('suitcase not found', null, 404);
        }

        return $this->responseMsg('data fetch successfully', new SuitcaseDetailResource($suitcase));
    }
}
