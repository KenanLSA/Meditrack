<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use DateInterval;
use DateTime;
use Illuminate\Http\Request;

use function PHPSTORM_META\map;

class AppointmentController extends Controller
{
    public function index() {
        $appointments_query = Appointment::query()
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
                'appointments.remarks'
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
                'remarks' => $a->remarks
            ];
        });

        return response()->json($appointments);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'patient_id' => 'required',
            'date' => ['required'],
            'start_time' => ['required'],
            'location_id' => ['required'],
            'consultation_type' => ['required'],
            'assigned_to' => ['required'],
            'remarks' => ['nullable'],
        ]);

        $et = new DateTime($data['start_time']);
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
}
