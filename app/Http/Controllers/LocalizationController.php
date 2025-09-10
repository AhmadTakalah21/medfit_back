<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\App;
use App\Http\Requests\Local\UpdateLocalRequest;
use Illuminate\Support\Facades\Log;

class LocalizationController extends Controller
{
    use ResponseTrait;

    public function updateLocal(UpdateLocalRequest $request)
    {
        Log::info($request->validated());
        $user = user();
        $user->update([
            'locale' => $request->locale,
        ]);
        App::setLocale($request->locale);
        return $this->successResponse('language updated successfully to . ' . $request->locale);
    }
}
