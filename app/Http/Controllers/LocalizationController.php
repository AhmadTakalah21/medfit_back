<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\App;
use App\Http\Requests\Local\UpdateLocalRequest;

class LocalizationController extends Controller
{
    use ResponseTrait;

    public function updateLocal(UpdateLocalRequest $request)
    {
        $user = user();
        $user->update([
            'locale' => $request->local,
        ]);
        App::setLocale($request->locale);
        return $this->successResponse('language updated successfully to . ' . $request->locale);
    }
}
