
<?php

// FUNCTION 1: Format course duration
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


// FUNCTION 2: Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}


// FUNCTION 3: Get course summaries
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" .
        formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}


// FUNCTION 4: Get total study weeks
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total +
        (int) $course["category"]["Length"],
        0
    );
}

?>
