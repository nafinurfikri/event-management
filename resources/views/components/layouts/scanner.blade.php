@props([
    'title' => null,
    'eventTitle' => null,
    'scannerLabel' => null,
    'attendanceCounter' => null,
])

@include('layouts.scanner', [
    'title' => $title,
    'eventTitle' => $eventTitle,
    'scannerLabel' => $scannerLabel,
    'attendanceCounter' => $attendanceCounter,
    'slot' => $slot,
])
