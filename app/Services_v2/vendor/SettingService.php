<?php

namespace App\Services_v2\vendor;
use App\Models\GeneralSetting;
use App\Models\GeneralSetting as ObjModel;
use App\Models\Module;
use App\Models\Module as ModuleModel;
use App\Models\Vendor;
use App\Services_v2\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use League\CommonMark\Extension\CommonMark\Renderer\Inline\ImageRenderer as InlineImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class SettingService extends BaseService
{
    protected string $folder = 'vendor/setting';
    protected string $route = 'vendorSetting';

    public function __construct(protected Vendor $vendor , protected ObjModel $objModel , protected ModuleModel $moduleModel ,  protected Google2FA $google2fa)
    {
        parent::__construct($objModel);
    }

    public function index()
    {

        $settings = $this->objModel->where("vendor_id" , auth("vendor")->user()->id)->get();


        $vendor_id = auth("vendor")->user()->id;
        $logo = $this->objModel->where("guard_name" , "vendor")->where("vendor_id" , $vendor_id)->where('key', 'like', 'logo')->first()?->value;
        $loader = $this->objModel->where("guard_name" , "vendor")->where("vendor_id" , $vendor_id)->where('key', 'like', 'loader')->first()?->value;
        $fav_icon = $this->objModel->where("guard_name" , "vendor")->where("vendor_id" , $vendor_id)->where('key', 'like', 'fav_icon')->first()?->value;

        return view($this->folder . '/index', [
            'bladeName' => trns($this->route),
            'settings' => $settings,
            'route' => $this->route,
            "logo" => $logo,
            "loader" => $loader,
            "fav_icon" => $fav_icon,
        ]);
    }

    public function store($data)
    {


        DB::beginTransaction();
        try {
            unset($data['_token']);
            $setting = $this->model->where('vendor_id' , auth("vendor")->user()->id)->first();


            $fileFields = ['logo', 'loader', 'fav_icon'];
            foreach ($fileFields as $field) {
                if (isset($data[$field])) {

                    if ($setting && $setting->$field && file_exists($setting->$field)) {
                        unlink($setting->$field);
                    }

                    $data[$field] = $this->handleFile($data[$field], 'uploads/settings');
                }
            }


            foreach ($data as $key => $value) {
                if (str_ends_with($key, 'Key') || $key === 'vat_modules') {
                    continue;
                }

                $settingKey = $data[$key.'Key'] ?? $key;
                $this->updateOrCreateSetting($settingKey, $value);
            }


            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => trns('Data updated successfully.')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => trns('Something went wrong.'),
                'error' => $e->getMessage()
            ]);
        }
    }

    public function secure_settings()
    {
        $user = Auth::guard('vendor')->user();


        if (!$user->twofa_secret || !$user->twofa_qr) {
            $secret = $this->google2fa->generateSecretKey();
            $encrypted_secret = encrypt($secret);

            $qrCodeDataUri = $this->generateQrCode($this->google2fa->getQRCodeUrl(
                config('app.name'),
                $user->email,
                $secret
            ));

            $user->update([
                'twofa_secret' => $encrypted_secret,
                'twofa_qr' => $qrCodeDataUri,
            ]);
        } else {
            // Get the existing secret if already set
            $secret = decrypt($user->twofa_secret);
        }

        return view("{$this->folder}/parts/secure", [
            'qrCode' => $user->twofa_qr,
            'manualCode' => $secret // Add the plain secret key for manual entry
        ]);
    }

    public function secure_update($request)
    {
        $user = Auth::guard('vendor')->user();

        $secret = decrypt($user->twofa_secret);

        if ($request->input('twofa_code') && $this->google2fa->verifyKey($secret, $request->input('twofa_code'))) {
            $user->update(['twofa_verify' => 1]);
            return redirect()->back();
        } else {
            return redirect()->back();
        }
    }

    public function secure_disable($request)
    {
        $user = Auth::guard('vendor')->user();

        // $secret = decrypt($user->twofa_secret);

        // if ($request->input('twofa_code') && $this->google2fa->verifyKey($secret, $request->input('twofa_code'))) {
        $user->update(['twofa_verify' => 0]);
        return redirect()->back()->with('success', trns('Two-factor authentication enabled successfully.'));
        // } else {
        // return redirect()->back()->with('error', trns('Invalid verification code.'));
        // }
    }






    protected function updateOrCreateSetting($key, $value)
    {
        $guardName = Auth::getDefaultDriver() == "vendor" ? "vendor" : "admin";
        $vendorId = $guardName === 'vendor' ? optional(Auth::guard('vendor')->user())->id : 0;

        $this->model->updateOrCreate(
            [
                'key' => $key,
                'guard_name' => $guardName,
                'vendor_id' => $vendorId,
            ],
            [
                'value' => $value,
            ]
        );
    }
    
    private function generateQrCode(string $qrCodeUrl): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svg = $writer->writeString($qrCodeUrl);

        // Convert SVG to Data URI
        $dataUri = 'data:image/svg+xml;base64,' . base64_encode($svg);

        return $dataUri;
    }
}
