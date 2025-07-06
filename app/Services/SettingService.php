<?php

namespace App\Services;

use App\Models\Setting;

class SettingService{
    

    public function show(){

        return Setting::firstOrFail();

    }


    public function update(array $data):Setting
    {

        $settings = Setting::firstOrFail();
        $settings->update($data);
        return $settings;
    }




}