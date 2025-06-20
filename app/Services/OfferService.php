<?php

namespace App\Services;

use App\Models\Offer;

class OfferService
{
    public function all()
    {
        $offers = Offer::latest()->get();
        return $offers;
    }

    public function create($data)
    {
        $offer = Offer::create($data);
        return $offer;
    }

    public function show(string $id)
    {
        $offer = Offer::findOrFail($id);
        return $offer;
    }

    public function update($id, $data)
    {
        $offer = Offer::whereId($id)->update($data);
        return $offer;
    }

    public function destroy(string $id)
    {
        return Offer::whereId($id)->delete();
    }
}
