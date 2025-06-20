<?php

namespace App\Services;

use App\Models\Coding;
use App\Models\Contract;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RoadSign;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\Activity;

class ReservationService
{
    public function __construct(private RoadSignService $roadSignService)
    {
    }

    public function all()
    {
        $reservations = Reservation::latest()->get();
        return $reservations;
    }

    public function paginate($num)
    {
        $query = Reservation::with('user');
        if (request()->has('search'))
        {
            $search = request()->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }
        $reservations = $query->latest()->paginate($num);
        foreach($reservations as $reservation)
        {
            if($reservation->type == "temporary" && $reservation->created_at > now())
                $reservation->delete();
        }
        $reservationsNew = Reservation::latest()->paginate($num);
        return $reservationsNew;
    }

    public function create($data)
    {
        DB::beginTransaction();
        try {
            if(request()->type == "temporary")
            {
                $data['total'] = 0;
                $startDate = Carbon::parse($data['start_date']);
                $endDate = Carbon::parse($data['end_date']);
                $daysCount = $startDate->diffInDays($endDate);
                $data['created_at'] = now()->addDays(1);

                if(!request()->has('user_id'))
                {
                    $user = User::create([
                        'admin_id' => $data['admin_id'],
                        'format' => $data['format'],
                    ]);
                    $format = $data['format'];
                }

                elseif(request()->has('user_id'))
                {
                    $user = User::whereId($data['user_id'])->first();
                    $format = $user->format;
                }
                $isFirstBooking = $user->reservations()->count() === 0;

                $maxNumber = Contract::max('number');
                $contract = Contract::create([
                    'user_id' => $user->id,
                    'number' => $maxNumber ? $maxNumber + 1 : 1,
                ]);
                foreach ($data['data'] as $d) {
                    $roadSign = $this->roadSignService->show($d['id']);
                    $code = Coding::whereModel($roadSign->coding->model)->whereFormat($format)->first();
                    $price = (float) $code->price;
                    $face = $d['facesValue'] ?? 1;
                    // $priceDay = $price / 30;
                    // $priceTime = $priceDay * $daysCount;
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                        $startDate1 = Carbon::parse($d['start_date']);
                        $endDate2 = Carbon::parse($d['end_date']);
                        $daysCount = $startDate1->diffInDays($endDate2);
                    }
                    $period = $this->getPeriodName($daysCount, $price);
                    $duration = $period['name'];
                    $priceTime = $period['price'];
                    if ($isFirstBooking && $daysCount <= 28) {
                        $priceTime = $price;
                    }
                    $total = $priceTime * $face;

                    if ($this->checkOverlappingBooking($d['id'], $data['start_date'], $data['end_date'], $d['facesValue'])) {
                        throw new \Exception("هذا المنتج محجوز في نفس الفترة");
                    }
                    if(request()->has('with_print'))
                    {
                        if($data['with_print'] == 1) {
                            if($roadSign->printing_price != null) {
                                $printing_price = $roadSign->printing_price;
                                $total = $total + $printing_price;
                            }
                        }
                    }

                    $reservation = Reservation::create([
                        'road_sign_id' => $d['id'],
                        'signs_number' => $d['signsValue'],
                        'number_of_faces' => $d['facesValue'],
                        'type' => $data['type'],
                        'note' => $d['note'] ?? null,
                        'with_print' => $data['with_print'] ?? 0,
                        'start_date' => isset($d['start_date']) ? $d['start_date'] : $data['start_date'],
                        'end_date' => isset($d['end_date']) ? $d['end_date'] : $data['end_date'],
                        'user_id' => $data['user_id'] ?? $user,
                        'total' => $total,
                        'duration' => $duration,
                        'admin_id' => $data['admin_id'],
                        'contract_id' => $contract->id,
                    ]);
                    Activity::causedBy(auth()->user())
                    ->performedOn($reservation)
                    ->log('Created a new reservation');
                }
            } else
            {
                $startDate = Carbon::parse($data['start_date']);
                $endDate = Carbon::parse($data['end_date']);
                $daysCount = $startDate->diffInDays($endDate);
                if(!request()->has('user_id'))
                {
                    $user = User::create([
                        'admin_id' => $data['admin_id'],
                        'format' => $data['format'],
                    ]);
                    $format = $data['format'];
                }
                elseif(request()->has('user_id'))
                {
                    $user = User::whereId($data['user_id'])->first();
                    $format = $user->format;
                }
                $isFirstBooking = $user->reservations()->count() === 0;
                $maxNumber = Contract::max('number');
                $contract = Contract::create([
                    'user_id' => $user->id,
                    'number' => $maxNumber ? $maxNumber + 1 : 1,
                ]);
                foreach ($data['data'] as $d) {
                    $roadSign = $this->roadSignService->show($d['id']);
                    $code = Coding::whereModel($roadSign->coding->model)->whereFormat($format)->first();
                    $price = (float) $code->price;
                    $face = $d['facesValue'] ?? 1;
                    // $priceDay = $price / 30;
                    // $priceTime = $priceDay * $daysCount;
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                         $startDate1 = Carbon::parse($d['start_date']);
                         $endDate2 = Carbon::parse($d['end_date']);
                         $daysCount = $startDate1->diffInDays($endDate2);
                    }
                    $period = $this->getPeriodName($daysCount, $price);
                    // dd($period);
                    $duration = $period['name'];
                    $priceTime = $period['price'];
                   if ($isFirstBooking && $daysCount <= 28) {
                        $priceTime = $price;
                    }
                    $total = $priceTime * $face;
                    // $duration = $this->getPeriodName($daysCount);
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                        $data['start_date'] = $d['start_date'];
                        $data['end_date'] = $d['end_date'];
                    }
                    if ($this->checkOverlappingBooking($d['id'], $data['start_date'], $data['end_date'], $d['facesValue'])) {
                        throw new \Exception("هذا المنتج محجوز في نفس الفترة");
                    }
                    if(request()->has('with_print'))
                    {
                        if($data['with_print'] == 1) {
                            if($roadSign->printing_price != null) {
                                $printing_price = $roadSign->printing_price;
                                $total = $total + $printing_price;
                            }
                        }
                    }

                    $reservation = Reservation::create([
                        'road_sign_id' => $d['id'],
                        'signs_number' => $d['signsValue'],
                        'number_of_faces' => $d['facesValue'],
                        'type' => $data['type'],
                        'note' => $d['note'] ?? null,
                        'with_print' => $data['with_print'] ?? 0,
                        'start_date' => isset($d['start_date']) ? $d['start_date'] : $data['start_date'],
                        'end_date' => isset($d['end_date']) ? $d['end_date'] : $data['end_date'],
                        'user_id' => $data['user_id'],
                        'total' => $total,
                        'duration' => $duration,
                        'admin_id' => $data['admin_id'],
                        'contract_id' => $contract->id,
                    ]);

                    $start = Carbon::parse($data['start_date']);
                    Order::create([
                        'type' => 'installation',
                        'date' => $start->subDay(),
                        'road_sign_id' => $d['id'],
                        'reservation_id' => $reservation->id,
                        'admin_id' => $data['admin_id'],
                    ]);

                    $end = Carbon::parse($data['end_date']);
                    Order::create([
                        'type' => 'uninstallation',
                        'date' => $end->addDay(),
                        'road_sign_id' => $d['id'],
                        'reservation_id' => $reservation->id,
                        'admin_id' => $data['admin_id'],
                    ]);

                    $payment = Payment::whereUserId($data['user_id'])->first();
                    if($payment) {
                        $payment->update([
                            'total' => $total + $payment->total,
                            'remaining_amount' => $total + $payment->remaining_amount,
                        ]);
                    } else {
                        Payment::create([
                            'total' => $total,
                            'remaining_amount' => $total,
                            'amount_paid' => 0,
                            'user_id' => $data['user_id'],
                            'admin_id' => $data['admin_id'],
                        ]);
                    }
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function show(string $id)
    {
        $reservation = Reservation::findOrFail($id);
        return $reservation;
    }

        public function update($id, $data)
    {
        $reservation = $this->show($id);
        if(request()->type == "temporary")
        {
            $data['total'] = 0;
            $roadSign = $this->roadSignService->show($reservation->road_sign_id);
            $startDate = Carbon::parse($data['start_date']);
            $endDate = Carbon::parse($data['end_date']);
            $daysCount = $startDate->diffInDays($endDate);
            $u = User::whereId($data['user_id'])->first();
            $code = Coding::whereModel($roadSign->coding->model)->whereFormat($u->format)->first();
            $price = (float) $code->price;
            // $price = $roadSign->coding->price;
            $face = $data['number_of_faces'] ?? 1;
            // $priceDay = $price / 30;
            // $priceTime = $priceDay * $daysCount;
            $period = $this->getPeriodName($daysCount, $price);
            $duration = $period['name'];
            $priceTime = $period['price'];
            $total = $priceTime * $face;
            // $duration = $this->getPeriodName($daysCount);
            if ($this->checkOverlappingBooking($reservation->road_sign_id, $data['start_date'], $data['end_date'], $data['number_of_faces'], $id)) {
                throw new \Exception("هذا المنتج محجوز في نفس الفترة");
            }
            if(request()->has('with_print'))
            {
                if($data['with_print'] == 1) {
                    if($roadSign->printing_price != null) {
                        $printing_price = $roadSign->printing_price;
                        $total = $total + $printing_price;
                    }
                }
            }
            $data['total'] = $total;
            $reservation = Reservation::whereId($id)->update($data);
        }

        else
        {
            $roadSign = $this->roadSignService->show($reservation->road_sign_id);
            $startDate = Carbon::parse($data['start_date']);
            $endDate = Carbon::parse($data['end_date']);
            $daysCount = $startDate->diffInDays($endDate);
            $u = User::whereId($data['user_id'])->first();
            $code = Coding::whereModel($roadSign->coding->model)->whereFormat($u->format)->first();
            $price = (float) $code->price;
            // $price = $roadSign->coding->price;
            $face = $data['number_of_faces'] ?? 1;
            // $priceDay = $price / 30;
            // $priceTime = $priceDay * $daysCount;
            $period = $this->getPeriodName($daysCount, $price);
            $duration = $period['name'];
            $priceTime = $period['price'];
            $total = $priceTime * $face;
            // $duration = $this->getPeriodName($daysCount);
            if ($this->checkOverlappingBooking($reservation->road_sign_id, $data['start_date'], $data['end_date'], $data['number_of_faces'], $id)) {
                throw new \Exception("هذا المنتج محجوز في نفس الفترة");
            }
            if(request()->has('with_print'))
            {
                if($data['with_print'] == 1) {
                    if($roadSign->printing_price != null) {
                        $printing_price = $roadSign->printing_price;
                        $total = $total + $printing_price;
                    }
                }
            }
            $data['total'] = $total;
            $data['duration'] = $duration;
            // ////////////////
            if($reservation->type == "permanent" && $data['type'] == "permanent")
            {
                $payment = Payment::whereUserId($data['user_id'])->first();
                $newTotal = ($payment->total - $reservation->total) + $data['total'];
                $newRemainingAmount = ($payment->remaining_amount - $reservation->total) + $data['total'];
                $payment->update([
                    'total' => $newTotal,
                    'remaining_amount' => $newRemainingAmount,
                ]);
            }
            // ////////////
            Reservation::whereId($id)->update($data);
            if($reservation->type == "temporary" && $data['type'] == "permanent")
            {
                $start = Carbon::parse($data['start_date']);
                Order::create([
                    'type' => 'installation',
                    'date' => $start->subDay(),
                    'road_sign_id' => $reservation->road_sign_id,
                    'reservation_id' => $reservation->id,
                    'admin_id' => $data['admin_id'],
                ]);

                $end = Carbon::parse($data['end_date']);
                Order::create([
                    'type' => 'uninstallation',
                    'date' => $end->addDay(),
                    'road_sign_id' => $reservation->road_sign_id,
                    'reservation_id' => $reservation->id,
                    'admin_id' => $data['admin_id'],
                ]);

                $payment = Payment::whereUserId($data['user_id'])->first();
                if($payment)
                {
                    $payment->update([
                        'total' => $total + $payment->total,
                        'remaining_amount' => $total + $payment->remaining_amount,
                    ]);
                }
                else
                {
                    $payment = Payment::create([
                        'total' => $total,
                        'remaining_amount' => $total,
                        'amount_paid' => 0,
                        'user_id' => $data['user_id'],
                        'admin_id' => $data['admin_id'],
                    ]);
                }
            }

        }
        return $reservation;
    }


    public function destroy(string $id)
    {
        $reservation = $this->show($id);
        $payment = Payment::whereUserId($reservation->user_id)->first();
        $payment->update([
            'total' => $payment->total - $reservation->total,
            'remaining_amount' => $payment->remaining_amount - $reservation->total,
        ]);
        return Reservation::whereId($id)->delete();
    }

    public function checkOverlappingBooking($roadSignId, $startDate, $endDate, $requiredFaces, $reservationId = null)
    {
        // استعلام لحجزات اللوحة التي تتداخل مع الفترة المحددة
        $overlappingReservations = Reservation::where('road_sign_id', $roadSignId)
            ->where(function ($query) use ($startDate, $endDate, $reservationId) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->where(function ($query) use ($reservationId) {
                if ($reservationId) {
                    $query->where('id', '!=', $reservationId);
                }
            })
            ->get();

        // حساب عدد اللوحات المحجوزة في الفترة المحددة
        $reservedFaces = $overlappingReservations->sum('number_of_faces'); // أو 'number_of_faces' حسب الحقول التي تستخدمها لتخزين عدد اللوحات المحجوزة

        // جلب عدد اللوحات المتاحة في اللوحة نفسها
        $roadSign = RoadSign::find($roadSignId);
        $totalFaces = $roadSign->number_of_faces; // هذا هو العدد الإجمالي للوجوه المتاحة

        // حساب عدد اللوحات المتبقية المتاحة
        $availableFaces = $totalFaces - $reservedFaces;

        // التحقق إذا كانت اللوحات المتاحة أقل من العدد المطلوب
        if ($availableFaces < $requiredFaces) {
            return true; // لا يمكن الحجز لأن العدد المتبقي أقل من المطلوب
        }
        return false; // يمكن الحجز لأن العدد المتبقي كافٍ
    }

    function getPeriodName(int $daysCount, float $basePrice): array
    {
        // تعريف الفترات الزمنية
        $periods = [
            7 => "أسبوع",
            14 => "أسبوعين",
            21 => "3 أسابيع",
            30 => "شهر",
            37 => "شهر وأسبوع",
            44 => "شهر وأسبوعين",
            51 => "شهر وثلاثة أسابيع",
            60 => "شهرين",
            67 => "شهرين وأسبوع",
            74 => "شهرين وأسبوعين",
            81 => "شهرين وثلاثة أسابيع",
            90 => "3 أشهر",
            97 => "3 أشهر وأسبوع",
            104 => "3 أشهر وأسبوعين",
            111 => "3 أشهر وثلاثة أسابيع",
            120 => "4 أشهر",
            127 => "4 أشهر وأسبوع",
            134 => "4 أشهر وأسبوعين",
            141 => "4 أشهر وثلاثة أسابيع",
            150 => "5 أشهر",
            157 => "5 أشهر وأسبوع",
            164 => "5 أشهر وأسبوعين",
            171 => "5 أشهر وثلاثة أسابيع",
            180 => "6 أشهر",
            187 => "6 أشهر وأسبوع",
            194 => "6 أشهر وأسبوعين",
            201 => "6 أشهر وثلاثة أسابيع",
            210 => "7 أشهر",
            217 => "7 أشهر وأسبوع",
            224 => "7 أشهر وأسبوعين",
            231 => "7 أشهر وثلاثة أسابيع",
            240 => "8 أشهر",
            247 => "8 أشهر وأسبوع",
            254 => "8 أشهر وأسبوعين",
            261 => "8 أشهر وثلاثة أسابيع",
            270 => "9 أشهر",
            277 => "9 أشهر وأسبوع",
            284 => "9 أشهر وأسبوعين",
            291 => "9 أشهر وثلاثة أسابيع",
            300 => "10 أشهر",
            307 => "10 أشهر وأسبوع",
            314 => "10 أشهر وأسبوعين",
            321 => "10 أشهر وثلاثة أسابيع",
            330 => "11 شهر",
            337 => "11 شهر وأسبوع",
            344 => "11 شهر وأسبوعين",
            351 => "11 شهر وثلاثة أسابيع",
            365 => "سنة"
        ];

        // حساب عدد الأشهر مع الأيام المتبقية
        $months = floor($daysCount / 28); // عدد الأشهر
        $remainingDays = $daysCount % 30; // الأيام المتبقية بعد حساب الأشهر

        // بناء الاسم وفقاً للمدة
        $periodName = '';

        // إذا كان هناك شهور
        if ($months > 0) {
            $periodName .= $months . ' أشهر';
        }

        // إذا كان هناك أيام متبقية بعد حساب الأشهر
        if ($remainingDays > 0) {
            if ($remainingDays <= 8 && $remainingDays >= 5) {
                $periodName .= ' و' . 'أسبوع';
            } elseif ($remainingDays <= 15 && $remainingDays >= 12) {
                $periodName .= ' و' . 'أسبوعين';
            } elseif ($remainingDays <= 23 && $remainingDays >= 19) {
                $periodName .= ' و' . '3 أسابيع';
            }
            //  elseif ($remainingDays == 30 ) {
            //     $periodName .= ' و' . 'شهر';
            // }
        }

        // حساب السعر بناءً على المدة
        $newPrice = 0;

        // حساب السعر لكل فترة بناءً على الأشهر والأيام المتبقية
        if ($months > 0) {
            $newPrice = $basePrice * $months;
        }

        if ($remainingDays > 0) {
            if ($remainingDays <= 8 && $remainingDays >= 5) {
                $newPrice += ($basePrice / 4);  // سعر الأسبوع
            } elseif ($remainingDays <= 15 && $remainingDays >= 12) {
                $newPrice += ($basePrice / 2);  // سعر الأسبوعين
            } elseif ($remainingDays <= 23 && $remainingDays >= 19) {
                $newPrice += (($basePrice / 4) * 3);  // سعر 3 أسابيع
            }
            // elseif ($remainingDays <= 31 && $remainingDays >= 28) {
            //     $newPrice += $basePrice;  // سعر شهر إضافي
            // }
        }

        return [
            'name' => $periodName,
            'price' => $newPrice
        ];
    }

    public function priceCalculation($data)
    {
        try {
            $finalTotal = 0;
            if(request()->type == "temporary") {
                $data['total'] = 0;
                $startDate = Carbon::parse($data['start_date']);
                $endDate = Carbon::parse($data['end_date']);
                $daysCount = $startDate->diffInDays($endDate);
                $data['created_at'] = now()->addDays(1);

                $user = User::whereId($data['user_id'])->first();
                $format = $user->format;

                $isFirstBooking = $user->reservations()->count() === 0;

                foreach ($data['data'] as $d) {
                    $roadSign = $this->roadSignService->show($d['id']);
                    $code = Coding::whereModel($roadSign->coding->model)->whereFormat($format)->first();
                    $price = (float) $code->price;
                    $face = $d['facesValue'] ?? 1;
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                        $startDate1 = Carbon::parse($d['start_date']);
                        $endDate2 = Carbon::parse($d['end_date']);
                        $daysCount = $startDate1->diffInDays($endDate2);
                    }
                    $price = (float) $code->price;
                    $period = $this->getPeriodName($daysCount, $price);
                    $duration = $period['name'];
                    $priceTime = $period['price'];
                    if ($isFirstBooking && $daysCount <= 28) {
                        $priceTime = $price;
                    }
                    $total = $priceTime * $face;
                    if ($this->checkOverlappingBooking($d['id'], $data['start_date'], $data['end_date'], $d['facesValue'])) {
                        throw new \Exception("هذا المنتج محجوز في نفس الفترة");
                    }
                    if(request()->has('with_print'))
                    {
                        if($data['with_print'] == 1) {
                            if($roadSign->printing_price != null) {
                                $printing_price = $roadSign->printing_price;
                                $total = $total + $printing_price;
                            }
                        }
                    }
                    $finalTotal = $finalTotal + $total;
                }
            } else {
                $startDate = Carbon::parse($data['start_date']);
                $endDate = Carbon::parse($data['end_date']);
                $daysCount = $startDate->diffInDays($endDate);

                $user = User::whereId($data['user_id'])->first();
                $format = $user->format;

                $isFirstBooking = $user->reservations()->count() === 0;

                foreach ($data['data'] as $d) {
                    $roadSign = $this->roadSignService->show($d['id']);
                    $code = Coding::whereModel($roadSign->coding->model)->whereFormat($format)->first();
                    $price = (float) $code->price;
                    $face = $d['facesValue'] ?? 1;
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                         $startDate1 = Carbon::parse($d['start_date']);
                         $endDate2 = Carbon::parse($d['end_date']);
                         $daysCount = $startDate1->diffInDays($endDate2);
                    }
                    $period = $this->getPeriodName($daysCount, $price);
                    $duration = $period['name'];
                    $priceTime = $period['price'];
                    if ($isFirstBooking && $daysCount <= 28) {
                        $priceTime = $price;
                    }
                    $total = $priceTime * $face;
                    if (isset($d['start_date']) && isset($d['end_date'])) {
                        $data['start_date'] = $d['start_date'];
                        $data['end_date'] = $d['end_date'];
                    }
                    if ($this->checkOverlappingBooking($d['id'], $data['start_date'], $data['end_date'], $d['facesValue'])) {
                        throw new \Exception("هذا المنتج محجوز في نفس الفترة");
                    }
                    if(request()->has('with_print'))
                    {
                        if($data['with_print'] == 1) {
                            if($roadSign->printing_price != null) {
                                $printing_price = $roadSign->printing_price;
                                $total = $total + $printing_price;
                            }
                        }
                    }
                    $finalTotal = $finalTotal + $total;
                }
            }
            return  $finalTotal;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function metersNumberPrintingCalculation($data)
    {
        $metersNumberPrinting = 0;
        foreach ($data['data'] as $d) {
            $roadSign = $this->roadSignService->show($d['id']);
            $metersNumberPrinting += $roadSign->meters_number_printing;
            // $metersNumberPrinting += ($roadSign->meters_number_printing * $d['facesValue']);
        }
        return $metersNumberPrinting;
    }

    public function contractRenewal($data)
    {
        DB::beginTransaction();
        try {
                $startDate = Carbon::parse($data['start_date']);
                $endDate = Carbon::parse($data['end_date']);
                $daysCount = $startDate->diffInDays($endDate);
                $u = $data['data'][0]['user_id'];
                $user = User::whereId($u)->first();
                $format = $user->format;

                $maxNumber = Contract::max('number');
                $contract = Contract::create([
                    'user_id' => $user->id,
                    'number' => $maxNumber ? $maxNumber + 1 : 1,
                ]);
                foreach ($data['data'] as $d) {
                    $roadSign = $this->roadSignService->show($d['id']);
                    $code = Coding::whereModel($roadSign->coding->model)->whereFormat($format)->first();
                    $price = (float) $code->price;
                    $face = $d['facesValue'] ?? 1;
                    // if (isset($d['start_date']) && isset($d['end_date'])) {
                    //      $startDate1 = Carbon::parse($d['start_date']);
                    //      $endDate2 = Carbon::parse($d['end_date']);
                    //      $daysCount = $startDate1->diffInDays($endDate2);
                    // }
                    $period = $this->getPeriodName($daysCount, $price);
                    // dd($period);
                    $duration = $period['name'];
                    $priceTime = $period['price'];
                    $total = $priceTime * $face;
                    // if (isset($d['start_date']) && isset($d['end_date'])) {
                    //     $data['start_date'] = $d['start_date'];
                    //     $data['end_date'] = $d['end_date'];
                    // }
                    if ($this->checkOverlappingBooking($d['id'], $data['start_date'], $data['end_date'], $d['facesValue'])) {
                        throw new \Exception("هذا المنتج محجوز في نفس الفترة");
                    }

                    $reservation = Reservation::create([
                        'road_sign_id' => $d['id'],
                        'signs_number' => $d['signsValue'],
                        'number_of_faces' => $d['facesValue'],
                        'type' => "permanent",
                        'note' => $d['note'] ?? null,
                        'with_print' => $data['with_print'] ?? 0,
                        'start_date' => $data['start_date'],
                        'end_date' => $data['end_date'],
                        'user_id' => $u,
                        'total' => $total,
                        'duration' => $duration,
                        'admin_id' => $data['admin_id'],
                        'contract_id' => $contract->id,
                    ]);

                    $start = Carbon::parse($data['start_date']);
                    Order::create([
                        'type' => 'installation',
                        'date' => $start->subDay(),
                        'road_sign_id' => $d['id'],
                        'reservation_id' => $reservation->id,
                        'admin_id' => $data['admin_id'],
                    ]);

                    $end = Carbon::parse($data['end_date']);
                    Order::create([
                        'type' => 'uninstallation',
                        'date' => $end->addDay(),
                        'road_sign_id' => $d['id'],
                        'reservation_id' => $reservation->id,
                        'admin_id' => $data['admin_id'],
                    ]);

                    $payment = Payment::whereUserId($u)->first();
                    if($payment) {
                        $payment->update([
                            'total' => $total + $payment->total,
                            'remaining_amount' => $total + $payment->remaining_amount,
                        ]);
                    } else {
                        Payment::create([
                            'total' => $total,
                            'remaining_amount' => $total,
                            'amount_paid' => 0,
                            'user_id' => $u,
                            'admin_id' => $data['admin_id'],
                        ]);
                    }
                }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}
