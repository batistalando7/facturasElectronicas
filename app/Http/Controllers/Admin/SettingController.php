<?php

namespace App\Http\Controllers\Admin;

use App\Class\ActivityLog;
use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $logger;

    public function __construct()
    {
        $this->logger = new ActivityLog();
    }

    public function index()
    {
        $setting = Setting::first();
        return view('admin.setting.index', compact('setting'));
    }

    public function store(StoreSettingRequest $request)
    {
        $setting = Setting::create($request->validated() + [
            'slug' => SlugHelper::generate($request->name, Setting::class, 'slug'),
            'logo' => UploadHelper::handleUpload($request, 'logo', 'setting/logo', $request->name)
        ]);

        $this->logger->log('setting', $setting, 'Registou novas Configurações');

        return redirect()->route('admin.settings.index')->with('success', 'Salvo com sucesso!');
    }
    
    public function update(UpdateSettingRequest $request, Setting $setting)
    {
        $setting->update($request->validated() + [
            'slug' => SlugHelper::generate($request->name, Setting::class, 'slug'),
            'logo' => UploadHelper::handleUpload($request, 'logo', 'settin/logo', $request->name)
        ]);

        $this->logger->log('setting', $setting, 'Actualizou as Configurações', [
            'campos_alterados' => $this->logger->getChangedProperties($setting),
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Salvo com sucesso!');
    }
}
