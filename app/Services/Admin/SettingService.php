<?php

namespace App\Services\Admin;

use App\Models\Admin;
use App\Models\GeneralSetting as ObjModel;

use App\Models\Module as ModuleModel;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use League\CommonMark\Extension\CommonMark\Renderer\Inline\ImageRenderer as InlineImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;

class SettingService extends BaseService
{

    protected string $folder = 'admin/setting';
    protected string $route = 'setting';


    public function __construct(protected ObjModel $objModel, protected ModuleModel $moduleModel , protected Admin $admin , protected Google2FA $google2fa)
    {
        parent::__construct($objModel);
    }

    public function index()
    {

        $settingModules = $this->model->where('key', 'like', 'vat_module_%')->pluck("key");
        $modules = $this->moduleModel->all();
        $settings = $this->objModel->pluck('value', 'key')->toArray();


        $vatModules = [];
        $vatSettings = $this->objModel->where('key', 'like', 'vat_module_%')->get();



        $logo = $this->model->where("guard_name", "admin")->where('key', 'like', 'logo')->first()?->value;
        $loader = $this->model->where("guard_name", "admin")->where('key', 'like', 'loader')->first()?->value;
        $fav_icon = $this->model->where("guard_name", "admin")->where('key', 'like', 'fav_icon')->first()?->value;

        foreach ($vatSettings as $setting) {
            $moduleId = str_replace('vat_module_', '', $setting->key);
            $vatModules[] = [
                "id" => $setting->id,
                'module_id' => $moduleId,
                'vat_value' => $setting->value,
            ];
        }

        $settingModules = $settingModules->map(function ($item) {
            return str_replace('vat_module_', "", $item);
        });

        $settings['vat_modules'] = $vatModules;

        $modules = collect($modules)
        ->reject(fn($mod) => $mod['id'] == 5);



        return view($this->folder . '/index', [
            'bladeName' => trns($this->route),
            'modulesN' => $modules,
            'settings' => $settings,
            'route' => $this->route,
            'logo' => $logo,
            'loader' => $loader,
            'fav_icon' => $fav_icon,
        ]);
    }

    
    public function store($data)
    {


        try {

            unset($data['_token']);
            $setting = $this->model->get();


            $fileFields = ['logo', 'loader', 'fav_icon'];
            foreach ($fileFields as $field) {
                if (isset($data[$field])) {

                    if ( isset($setting[$field]) && $setting[$field] && file_exists($setting[$field])) {
                        unlink($setting[$field]);
                    }

                    $data[$field] = $this->handleFile($data[$field], 'uploads/settings');
                }
            }

// dd($data);
            foreach ($data as $key => $value) {
                if (str_ends_with($key, 'Key') || $key === 'vat_modules') {
                    continue;
                }

                $this->updateOrCreateSetting($key, $value);
            }


            if (isset($data['vat_modules'])) {
                $this->model->where('key', 'like', 'vat_module_%')->delete();



                foreach ($data['vat_modules'] as $index => $module) {
                    if (!empty($module['module_id']) && $module['module_id'] != null && isset($module['vat_value'])) {
                        $newModule = $this->moduleModel->where("id", $module['module_id'])->first();
                        $name = $newModule->id ?? null;
                        $key = 'vat_module_' . $name;
                        $this->model->create([
                            'key' => $key,
                            'guard_name' => "admin",
                            'value' => $module['vat_value']
                        ]);
                    }
                }
            }

            return response()->json([
                'status' => 200,
                'message' => trns('Data updated successfully.')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => trns('Something went wrong.'),
                'error' => $e->getMessage()
            ]);
        }
    }






    protected function updateOrCreateSetting($key, $value)
    {
        $guardName = Auth::getDefaultDriver() == "vendor" ? "vendor" : "admin";

        $this->model->updateOrCreate(
            [
                'key' => $key,
                'guard_name' => $guardName,
            ],
            [
                'value' => $value,
            ]
        );
    }

    public function secure_settings()
    {
        $user = $this->admin->find(Auth::id());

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
            try {
                $secret = decrypt($user->twofa_secret);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Re-generate secret if decryption fails
                $secret = $this->google2fa->generateSecretKey();
                $user->update(['twofa_secret' => encrypt($secret)]);
            }
        }

        return view("{$this->folder}/parts/secure", [
            'qrCode' => $user->twofa_qr,
            'manualCode' => $secret // Add the plain secret key for manual entry
        ]);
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

    public function secure_update($request)
    {
        $user = $this->admin->find(Auth::id());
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
        $user = $this->admin->find(Auth::id());
        // $secret = decrypt($user->twofa_secret);

        // if ($request->input('twofa_code') && $this->google2fa->verifyKey($secret, $request->input('twofa_code'))) {
        $user->update(['twofa_verify' => 0]);
        return redirect()->back()->with('success', trns('Two-factor authentication enabled successfully.'));
        // } else {
        // return redirect()->back()->with('error', trns('Invalid verification code.'));
        // }
    }
}
