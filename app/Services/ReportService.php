<?php

namespace App\Services;

use App\Models\User;
use App\Models\Report;

class ReportService
{


    public function create(array $data, $id)
    {
        $user = User::query()->findOrFail($id);

        $report = $user->report;

        $data['length'] = $user->information?->length;
        $data['current_weight'] = $user->information?->current_weight;

        if ($report == null) {
            $data['user_id'] = $id;
            $report = Report::query()
                ->create($data);
        } else {
            $report->update($data);
        }

        return $user;
    }

    public function show($id)
    {
        $user = User::query()->findOrFail($id);

        $report = $user->report;

        return $report;
    }
}
