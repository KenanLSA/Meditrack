<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Appointment;
use App\Models\Attachment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request) {

        $search = $request->input('search');
        $dropdown = $request->input('dropdown');

        if ($dropdown) {
            $patients = Patient::select(['id', 'reference', 'last_name', 'first_name'])->get();

            return response()->json($patients);
        }

        $customers_query = Patient::query()->latest();

        if ($search && strlen($search) > 0) {
            foreach (explode(" ", $search) as $s) {
                $s = strval($s);
                $s = trim($s);
                if ($s === "") continue;
                $customers_query->orWhereLike('first_name', '%'.$s.'%')
                    ->orWhereLike('last_name', '%'.$s.'%')
                    ->orWhereLike('phone', '%'.$s.'%');
            }
        }

        $customers = $customers_query->paginate(10);

        return $customers;
    }

    public function store(StorePatientRequest $request) {

        $data = $request->validated();
        $data['reference'] = Patient::generate_reference();

        Patient::create($data);

        return response()->json($data, 201);
    }

    public function update(UpdatePatientRequest $request, Patient $patient) {
        $data = $request->validated();
        $patient->update($data);

        return response()->noContent();
    }

    public function destroy(Patient $patient) {
        $patient->delete();

        return response()->noContent(204);
    }

    public function get_attachments(int $id) {
        $attachments = Attachment::where('patient_id', $id)->orderBy('title')->get();

        return response()->json($attachments);
    }

    public function add_attachment(Request $request, Patient $patient) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:2048',
        ]);

        $filename = $request->file('file')->getClientOriginalName();
        $path = $request->file('file')->storeAs('attachments/'.$patient->reference, $filename);

        $appointment = Attachment::create([
            'title' => $data['title'],
            'path' => $path,
            'patient_id' => $patient->id
        ]);

        return response()->json([
            'appointment' => $appointment
        ], 201);
    }

    public function download_attachment(Attachment $attachment) {
        return Storage::download($attachment->path);
    }

    public function get_appointments(Patient $patient) {
        $appointments = Appointment::map($patient->appointments());

        return response()->json($appointments);
    }

    public function get_medical_certificates(Patient $patient) {
        $appointments = $patient->appointments;
        $medical_certificates = [];

        foreach ($appointments as $appointment) {
            $mc = $appointment->medical_certificate()->with('appointment')->first();

            if ($mc)
                $medical_certificates[] = $mc;
        }

        return response()->json($medical_certificates);
    }

    public function get_prescriptions(Patient $patient) {
        $appointments = $patient->appointments;
        $prescriptions = [];

        foreach ($appointments as $appointment) {
            $pres = $appointment->prescription()
                ->select('id', 'appointment_id')
                ->with([
                    'appointment' => function($query) {
                        $query->select('id', 'reference', 'date','assigned_to')
                            ->with('owner:id,name');
                    }
                ])
                ->first();

            if ($pres) $prescriptions[] = $pres;
        }

        return response()->json($prescriptions);
    }
}
