<?php

/**
 * Format a number of weeks as readable text.
 * 1  -> "1 week"
 * 6  -> "6 weeks"
 */
function formatDuration($weeks) {
    $weeks = (int) $weeks;                 // accept "6" or 6
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * array_filter: keep only the courses at one level.
 * Returns a shorter list, original keys preserved.
 */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/**
 * array_map: turn every course into one "Title (Length)" line.
 */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"]
            . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

/**
 * array_reduce: add every course length into one total number of weeks.
 */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}