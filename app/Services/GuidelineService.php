<?php

namespace App\Services\Admin;

use App\Models\Guideline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuidelineService
{
    public function create(array $data): Guideline
    {
        return DB::transaction(function () use ($data) {
            $guideline = Guideline::create([
                'is_active' => $data['is_active'],
                'sort' => $data['sort'] ?? 0,
            ]);

            $guideline->setTranslations('title', $data['title']);
            $guideline->setTranslations('description', $data['description'] ?? []);
            $guideline->save();

            return $guideline;
        });
    }

    public function update(Guideline $guideline, array $data): Guideline
    {
        return DB::transaction(function () use ($guideline, $data) {
            $guideline->update([
                'is_active' => $data['is_active'],
                'sort' => $data['sort'] ?? 0,
            ]);

            $guideline->setTranslations('title', $data['title']);
            $guideline->setTranslations('description', $data['description'] ?? []);
            $guideline->save();

            return $guideline;
        });
    }

    // ✅ تعديل اسم الدالة لتتطابق مع ما يُستدعى في الـ Controller
    public function destroy(Guideline $guideline): bool
    {
        return $guideline->delete();
    }

    // (اختياري) إذا كنت تستخدم الفلترة في index
    public function getGuidelines($filter, Request $request)
    {
        $query = Guideline::query();

        // مثال على فلترة بسيطة
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $query->latest()->paginate($request->input('per_page', 15));
    }
}
