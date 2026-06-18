<?php

namespace App\Traits;

trait NearestDistance
{
    private function sortByNearestDistance($query, $lat, $long)
    {
        if ($lat && $long) {
            return $query->selectRaw("
            *,
            (6371 * acos(
                cos(radians(?)) *
                cos(radians(SUBSTRING_INDEX(location, ',', 1))) *
                cos(radians(SUBSTRING_INDEX(location, ',', -1)) - radians(?)) +
                sin(radians(?)) *
                sin(radians(SUBSTRING_INDEX(location, ',', 1)))
            )) AS distance",
                [$lat, $long, $lat]
            )
                ->orderBy('distance', 'asc');
        }

        return response()->json(['error' => 'Latitude and Longitude are required for nearestDistance sorting'], 400);
    }
}
