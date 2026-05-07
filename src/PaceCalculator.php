<?php

namespace Dregozone\RunTools;

use InvalidArgumentException;

class PaceCalculator
{
    private const METERS_PER_KM   = 1000;
    private const METERS_PER_MILE = 1609.34;

    /**
     * Calculate the running pace for a given distance and time.
     *
     * @param int    $distance Distance in meters.
     * @param int    $time     Time in seconds.
     * @param string $unit     Unit of pace ('km' or 'miles'). Defaults to 'km'.
     * @return string Pace in the format "mm:ss per km" or "mm:ss per mile".
     * @throws InvalidArgumentException If the distance or time is invalid or the unit is unsupported.
     */
    public static function calculatePace(int $distance, int $time, string $unit = 'km'): string
    {
        if ($distance <= 0) {
            throw new InvalidArgumentException("Distance must be greater than zero.");
        }

        if ($time <= 0) {
            throw new InvalidArgumentException("Time must be greater than zero.");
        }

        [$conversionFactor, $label] = match ($unit) {
            'km'    => [self::METERS_PER_KM, 'km'],
            'miles' => [self::METERS_PER_MILE, 'mile'],
            default => throw new InvalidArgumentException("Unsupported unit. Only 'km' and 'miles' are supported."),
        };

        $paceInSeconds = $time / ($distance / $conversionFactor);

        $minutes = (int) floor($paceInSeconds / 60);
        $seconds = (int) round(fmod($paceInSeconds, 60));

        return sprintf('%02d:%02d per %s', $minutes, $seconds, $label);
    }
}
