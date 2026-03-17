<?php

/**
 * Calculates a Burnout Score from 0 to 100
 * Logic:
 * - High Stress increases score significantly.
 * - Lack of Sleep (less than 7 hours) adds a penalty.
 * - Excessive Study (more than 10 hours) adds a penalty.
 */
function calculateBurnout($sleep, $study, $stress) {
    $score = 0;

    // 1. Stress Impact (Stress is 1-10, so multiply by 6 for a base of 60)
    $score += ($stress * 6);

    // 2. Sleep Penalty (If sleep < 7 hours, add 10 points for every hour missed)
    if ($sleep < 7) {
        $score += (7 - $sleep) * 10;
    }

    // 3. Overworking Penalty (If study > 10 hours, add 5 points for every extra hour)
    if ($study > 10) {
        $score += ($study - 10) * 5;
    }

    // 4. Cap the results between 0 and 100
    if ($score > 100) $score = 100;
    if ($score < 0) $score = 0;

    return $score;
}

/**
 * Returns a color/status based on the score
 */
function getBurnoutStatus($score) {
    if ($score < 30) return "Healthy";
    if ($score < 70) return "At Risk";
    return "High Burnout";
}
?>
