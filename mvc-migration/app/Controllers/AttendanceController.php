<?php

class AttendanceController extends Controller
{
    private AttendanceModel $attendanceModel;

    public function __construct()
    {
        $this->attendanceModel = $this->model('AttendanceModel');
    }

    public function print(int $eventId): void
    {
        $data = $this->attendanceModel->getPrintData($eventId);

        if (!$data) {
            die('Attendance data not found.');
        }

        $this->view('attendance/print', $data);
    }
}