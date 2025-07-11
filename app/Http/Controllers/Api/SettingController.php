<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Http\Resources\SettingResource;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(protected SettingService $settingService) {}

    public function show()
    {

        $settings = $this->settingService->show();

        return $this->dataSuccessResponse(__('messages.done'), new SettingResource($settings));
    }


    public function update(UpdateSettingRequest $request)
    {

        $data = $request->validated();
        $settings = $this->settingService->update($data);

        return $this->dataSuccessResponse(__('messages.done'), new SettingResource($settings));
    }
}
