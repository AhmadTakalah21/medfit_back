<?php

namespace App\Providers;

use App\Enums\Live\LiveStatusEnum;
use App\Enums\VideoPrivacyEnum;
use App\Enums\VideoStatusEnum;
use App\Models\ContactInfo;
use App\Models\Live;
use App\Models\LiveMember;
use App\Models\Offer;
use App\Models\SearchHistory;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\Video;
use App\Models\VideoComment;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteBindingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Contact infos 
        // Route::bind('myContactInfo', function ($value) {
        //     return ContactInfo::where('id', $value)
        //         ->where('user_id', user()->id)
        //         ->firstOrFail();
        // });


    }
}
