<?php

namespace App\Services;

use App\Models\RoadSign;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RoadSignService
{
    public function all()
    {
        $roadSigns = RoadSign::latest()->get();
        return $roadSigns;
    }

    public function paginate($num)
    {
        $query = RoadSign::with('reservations')->with('coding');
        if (request()->has('search')) {
            $search = request()->search;
            $query->where(function($query) use ($search) {
                $query->where('place', 'like', "%$search%")
                      ->orWhere('region', 'like', "%$search%")
                      ->orWhere('city', 'like', "%$search%");
            })
            ->orWhereHas('coding', function($query) use ($search) {
                $query->where('model', 'like', "$search%")
                      ->orWhere('type', 'like', "%$search%")
                      ->orWhere('size', 'like', "%$search%");
            });
        }

        if(request()->has('city'))
            $query->where('city', request()->city);


        if(request()->has('status'))
        {
            if(request()->status == "قيد الإنشاء")
                $query->where('status', request()->status);

            if(request()->status == "محجوز")
                $query->whereHas('reservations');

            if(request()->status == "متاح")
                $query->whereDoesntHave('reservations')->where('status', request()->status);
        }


        if (request()->has('start_date') || request()->has('end_date'))
        {
            if(request()->has('start_date') && request()->has('end_date'))
            {
                $startDate = request()->input('start_date');
                $endDate = request()->input('end_date');
                $query->whereDoesntHave('reservations', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                              ->where('end_date', '>=', $endDate);
                    });
                });
            }
            elseif (request()->has('start_date'))
            {
                $startDate = request()->input('start_date');
                $query->whereDoesntHave('reservations', function ($query) use ($startDate) {
                    $query->whereBetween('start_date', [$startDate, $startDate])
                        ->orWhereBetween('end_date', [$startDate, $startDate])
                        ->orWhere(function ($query) use ($startDate) {
                            $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $startDate);
                        });
                });
            }

            elseif (request()->has('end_date')) {
                $endDate = request()->input('end_date');
                $currentDate = now()->toDateString();
                $query->whereDoesntHave('reservations', function ($query) use ($currentDate, $endDate) {
                    $query->whereBetween('start_date', [$currentDate, $endDate])
                          ->orWhereBetween('end_date', [$currentDate, $endDate])
                          ->orWhere(function ($query) use ($currentDate, $endDate) {
                              $query->where('start_date', '<=', $currentDate)
                                    ->where('end_date', '>=', $endDate);
                          });
                });
            }
        }

        $roadSigns = $query->whereStatus("متاح")->join('codings', 'codings.id', '=', 'road_signs.coding_id')
        ->orderBy('codings.size', 'DESC')->orderBy('road_signs.region', 'asc')->select('road_signs.*')
        ->paginate($num);
        return $roadSigns;

        // $roadSigns = $query->orderBy('place', 'asc')->paginate($num);
        // return $roadSigns;
    }

    public function create($data)
    {
        $roadSign = RoadSign::create($data);
        return $roadSign;
    }

    public function show(string $id)
    {
        $roadSign = RoadSign::findOrFail($id);
        return $roadSign;
    }

    public function update($id, $data)
    {
        $roadSign = RoadSign::whereId($id)->update($data);
        return $roadSign;
    }

    public function destroy(string $id)
    {
        $roadSign = RoadSign::whereId($id)->first();
        if (!$roadSign) {
            throw new ModelNotFoundException('اللوحة غير موجودة.');
        }
        $hasFutureReservation = $roadSign->reservations()->where('start_date', '>', Carbon::today())->exists();
        if ($hasFutureReservation) {
            throw new \Exception("لا يمكن حذف اللوحة لأن هناك حجز بعد تاريخ اليوم.");
        }
        return $roadSign->delete();
    }
}
