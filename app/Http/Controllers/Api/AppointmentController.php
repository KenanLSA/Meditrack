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

        $date_param = $request->input('date');
        if ($date_param) {
            $appointments_query->where('date', $date_param);
        }

        $appointments_query = $appointments_query
            ->join('patients', 'patients.id', '=', 'appointments.patient_id')
            ->join('users', 'users.id', '=', 'appointments.assigned_to')
            ->join('locations', 'locations.id', '=', 'appointments.location_id')
            ->select([
                'appointments.id as id',
                'appointments.reference as reference',
                'patients.last_name', 
                'patients.first_name', 
                'users.name as doctor',
                'appointments.date',
                'appointments.start_time', 
                'appointments.end_time',
                'locations.name as location',
                'appointments.consultation_type',
                'appointments.remarks',
                'appointments.status'
            ]);

        $appointments = $appointments_query->orderByDesc('appointments.created_at')->get();

        $appointments = $appointments->map(function ($a) {
            return [
                'id' => $a->id,
                'reference' => $a->reference,
                'patient_name' => $a->first_name.' '.$a->last_name,
                'date' => $a->date,
                'time_slot' => $a->start_time.' - '.$a->end_time,                
                'doctor' => $a->doctor,
                'location' => $a->location,
                'consultation_type' => $a->consultation_type,
                'remarks' => $a->remarks,
                'status' => $a->status
            ];
        });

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
