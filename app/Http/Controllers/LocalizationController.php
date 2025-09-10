<?php

namespace App\Http\Controllers;

use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocalizationController extends Controller
{
    use ResponseTrait;

    public function updateLocal(Request $request)
    {
        $user = user();
        $user->update([
            'local' => $request->local,
        ]);
        App::setLocale($request->local);
        return $this->successResponse('language updated successfully to . ' . $request->local);
    }
}
