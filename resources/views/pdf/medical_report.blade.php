<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medical Report</title>
    <style>
        *, *:before, *:after {
            box-sizing: border-box;
            padding: 0;
            margin: 0;

            font-family: "Noto Sans Syriac", sans-serif;
        }

        body {
            padding: 1.8rem;
        }

        .user_data {
            font-weight: bold;
            text-decoration: underline dotted;
        }

    </style>
</head>
<body>
<img src="/resources/js/assets/images/Purahoo_logo.png" style="width: 50%; height: auto;">
<br/>
<br/>
<br/>
<h3 style="text-align: center">Medical Report</h3>
<br/><br/>

<p><span class="user_data">Date: </span>{{ $medical_report->created_at->format('Y-m-d') }}</p>
<p><span class="user_data">Patient: </span>{{ $medical_report->appointment->patient->first_name.' '.$medical_report->appointment->patient->last_name }}</p>
<p><span class="user_data">NIC: </span>{{ $medical_report->appointment->patient->nic ?? '-' }}</p>
<p><span class="user_data">Age: </span>{{ $medical_report->appointment->patient->age ?? '-' }}</p>

<br/>

<h4>Consultation For: <span style="font-weight: normal">{{ $medical_report->consultation_for }}</span></h4>

<br/>

<h4>Medical History: <span style="font-weight: normal">{{ $medical_report->medical_history }}</span></h4>

<br/>

<h4>Examination: <span style="font-weight: normal">{{ $medical_report->examination }}</span></h4>

<br/>

<h4>Investigations: <span style="font-weight: normal">{{ $medical_report->investigations }}</span></h4>

<br/>

<h4>Ultrasound: <span style="font-weight: normal">{{ $medical_report->ultrasound }}</span></h4>

<br/>

<h4>Diagnosis: <span style="font-weight: normal">{{ $medical_report->diagnosis }}</span></h4>

<br/>

<h4>Prescription: <span style="font-weight: normal">{{ $medical_report->prescription }}</span></h4>

<br/>

<h4>Plan: <span style="font-weight: normal">{{ $medical_report->plan }}</span></h4>

<br/>

</body>
</html>
