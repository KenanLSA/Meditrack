<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prescription</title>
    <style>
        *, *:before, *:after {
            box-sizing: border-box;
            padding: 0;
            margin: 0;

            font-family: "Noto Sans Syriac", sans-serif;
            font-size: small;
        }

        body {
            padding: 1.8rem;
        }

        .user_data {
            font-weight: bold;
            text-decoration: underline dotted;
        }

        th {
            background-color: lightgray;
        }

        th, td {
            text-align: left;
            padding-left: 0.4rem;
        }

    </style>
</head>
<body>
<img src="/resources/js/assets/images/Purahoo_logo.png" style="width: 50%; height: auto;">
<br/><br/><br/>

<h3 style="text-align: center">Prescription</h3>

<br/>

<p>Date: <span class="user_data">{{ $prescription->created_at->format('Y-m-d') }}</span></p>

<br/>


Name: <span class="user_data">{{ $prescription->appointment->patient->first_name }} {{ $prescription->appointment->patient->last_name }}</span>

<br/>

NIC: <span class="user_data">{{ $prescription->appointment->patient->nic ?? '-' }}</span>

<br/>

Age: <span class="user_data">{{ $prescription->appointment->patient->age ?? '-' }}</span>

<br/>

Address: <span class="user_data">{{ $prescription->appointment->patient->address ?? '-' }}</span>

    <br/><br/>

<h4>Diagnosis</h4>

<br/>

<p>{{ $prescription->diagnosis }}</p>

<br/>

<h4>Medicines</h4>

<br/>

<table style="width: 100%">
    <thead>
        <th>Medicine</th>
        <th>Dosage</th>
        <th>Frequency</th>
        <th>Duration</th>
    </thead>
    <tbody>
    @foreach($prescription->medicines as $med)
        @continue(empty($med['name']))

        <td>{{ $med['name'] ?? '-' }}</td>
        <td>{{ $med['dosage'] ?? '-' }}</td>
        <td>{{ $med['frequency'] ?? '-' }}</td>
        <td>{{ $med['duration'] ?? '-' }}</td>
    @endforeach
    </tbody>
</table>

<br/>

<h4>Doctor Notes</h4>

<br/>

<p>{{ $prescription->doctor_notes && '-' }}</p>

<br/>

<h4>Performed Medical Tests</h4>

<br/>

<ul style="padding-left: 1.6rem">
    @foreach($prescription->tests as $test)
        <li>{{ $test->name }}</li>
    @endforeach
</ul>

</body>
</html>
