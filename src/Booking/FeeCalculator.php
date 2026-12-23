<?php
/*
 * Full Name: LIM CHENG ZE
 * Student Reg. Number: 18DIT25F1166
 * Class: SW4-G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
<?php
namespace App\Booking;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                "Booking hours must be between 1 and 4."
            );
        }

        $selectedCourt = null;

        foreach ($this->courts as $court) {
            if ($court['id'] === $courtId) {
                $selectedCourt = $court;
                break;
            }
        }

        if ($selectedCourt === null) {
            throw new \InvalidArgumentException(
                "Invalid court selected."
            );
        }

        $startTimestamp = strtotime($startTime);

        if ($startTimestamp === false ||
            date('H:i', $startTimestamp) !== $startTime) {
            throw new \InvalidArgumentException(
                "Invalid start time."
            );
        }

        $startHour = (int) date('G', $startTimestamp);

        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new \InvalidArgumentException(
                "Booking must be between 08:00 and 22:00."
            );
        }

        $totalFee = 0.0;

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = $startHour + $i;

            if ($currentHour >= 17 && $currentHour < 22) {
                $totalFee += $selectedCourt['peakRate'];
            } else {
                $totalFee += $selectedCourt['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}