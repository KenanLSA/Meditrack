<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentRequest;
use App\Http\Requests\AppointmentUpdateRequest;
use App\Models\Appointment;
use DateInterval;
use DateTime;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request) {
        $appointments_query = Appointment::query();

        $search = $request->input('search');

        if ($search) {
            $appointments_query->search($search);
        }

        $date_param = $request->input('date');

        if ($date_param) {
            $appointments_query->where('date', $date_param);
        }

        $appointments = Appointment::map($appointments_query);
        
        return response()->json($appointments);
    }

    public function store(AppointmentRequest $request) {
        $data = $request->validated();

        $apt_exists = Appointment::where('date', $data['date'])
            ->where('start_time', $data['start_time'])
            ->where('assigned_to', $data['assigned_to'])
            ->exists();

        if ($apt_exists) {
            return response()->json([
                'message' => 'appointment for this date, time, and doctor already taken'
            ], 400);
        }

        $et = new DateTime($data['start_time']);

        $et_hour = (int) $et->format('H');

        if (($et_hour < 8 ) || (($et_hour >= 18 ) && $et->format('H:i') !== '18:00')) {
            return response()->json([
                'message' => 'appointment time must be from 08:00 to 18:00'
            ], 400);
        }

        $et->add(new DateInterval('PT30M'));

        Appointment::create([
            'reference' => Appointment::generate_reference(),
            'patient_id' => $data['patient_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $et->format('H:i'),
            'location_id' => $data['location_id'],
            'consultation_type' => $data['consultation_type'],
            'assigned_to' => $data['assigned_to'],
            'remarks' => $data['remarks']
        ]);

        return response()->noContent();
    }

    public function detail(Appointment $appointment) {
        return response()->json($appointment);
    }

    public function update(Appointment $appointment, AppointmentUpdateRequest $request) {
        $data = $request->validated();
        $appointment->update($data);

        return response()->noContent();
    }

    public function destroy(Appointment $appointment) {
        $appointment->delete();
        return response()->noContent();
    }

    public function set_status(Request $request, Appointment $appointment) {
        $data = $request->validate([
            'status' => ['required']
        ]);

        $appointment->update($data);

        return response()->noContent();
    }
}
