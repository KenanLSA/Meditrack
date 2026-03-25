<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        body {
            padding: 18px 24px;
            font-size: 11px;
            color: #222;
            line-height: 1.35;
        }

        .header {
            width: 100%;
            margin-bottom: 8px;
        }

        .logo {
            width: 220px;
            height: auto;
        }

        .title {
            text-align: center;
            margin-top: 4px;
            margin-bottom: 4px;
        }

        .title h1 {
            font-size: 20px;
            color: #1b5e7a;
            letter-spacing: 1px;
        }

        .date {
            text-align: center;
            font-size: 11px;
            margin-bottom: 14px;
        }

        .section {
            margin-top: 14px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1b5e7a;
            border-bottom: 1px solid #cfcfcf;
            padding-bottom: 3px;
            margin-bottom: 8px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            width: 50%;
            padding: 4px 6px 6px 0;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            margin-bottom: 1px;
        }

        .value {
            margin-bottom: 6px;
        }

        .box {
            border: 1px solid #cfcfcf;
            padding: 8px 10px;
            background: #fafafa;
            margin-top: 4px;
        }

        .med-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .med-table th {
            background: #1b5e7a;
            color: #fff;
            text-align: left;
            padding: 8px;
            font-size: 11px;
        }

        .med-table td {
            border: 1px solid #d9d9d9;
            padding: 8px;
            vertical-align: top;
        }

        .med-table tr:nth-child(even) td {
            background: #f8f8f8;
        }

        .list {
            padding-left: 18px;
            margin-top: 4px;
        }

        .list li {
            margin-bottom: 3px;
        }

        .signature {
            margin-top: 28px;
            text-align: right;
        }

        .signature-line {
            width: 180px;
            border-top: 1px solid #333;
            display: inline-block;
            text-align: center;
            padding-top: 4px;
            font-size: 10px;
        }

        .footer {
            margin-top: 14px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

@php
    $patient = $prescription->appointment->patient ?? null;
    $medicines = $prescription->medicines ?? [];
    $tests = $prescription->tests ?? [];
@endphp

<table class="header">
    <tr>
        <td style="text-align: left;">
            <img src="/resources/js/assets/images/Purahoo_logo.png" class="logo" alt="Logo">

        </td>
    </tr>
</table>

<div class="title">
    <h1>PRESCRIPTION</h1>
</div>

<div class="date">
    Date: {{ $prescription->created_at ? $prescription->created_at->format('d/m/Y') : '-' }}
</div>

<div class="section">
    <div class="section-title">Patient Details</div>

    <table class="details">
        <tr>
            <td>
                <div class="label">Name</div>
                <div class="value">
                    {{ trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? '')) ?: '-' }}
                </div>
            </td>
            <td>
                <div class="label">NIC</div>
                <div class="value">{{ $patient->nic ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="label">Age</div>
                <div class="value">{{ $patient->age ?? '-' }}</div>
            </td>
            <td>
                <div class="label">Address</div>
                <div class="value">{{ $patient->address ?? '-' }}</div>
            </td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Diagnosis</div>
    <div class="box">
        {{ $prescription->diagnosis ?? '-' }}
    </div>
</div>

<div class="section">
    <div class="section-title">Medicines</div>

    <table class="med-table">
        <thead>
            <tr>
                <th style="width: 34%;">Medicine</th>
                <th style="width: 22%;">Dosage</th>
                <th style="width: 22%;">Frequency</th>
                <th style="width: 22%;">Duration</th>
            </tr>
        </thead>
        <tbody>
            @php $hasMedicine = false; @endphp

            @foreach(($medicines ?? []) as $med)
                @continue(empty($med['name']))
                @php $hasMedicine = true; @endphp
                <tr>
                    <td>{{ $med['name'] ?? '-' }}</td>
                    <td>{{ $med['dosage'] ?? '-' }}</td>
                    <td>{{ $med['frequency'] ?? '-' }}</td>
                    <td>{{ $med['duration'] ?? '-' }}</td>
                </tr>
            @endforeach

            @if(!$hasMedicine)
                <tr>
                    <td colspan="4">No medicines prescribed</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="section">
    <div class="section-title">Doctor Notes</div>
    <div class="box">
        {{ $prescription->doctor_notes ?: '-' }}
    </div>
</div>

<div class="section">
    <div class="section-title">Performed Medical Tests</div>

    <ul class="list">
        @forelse(($tests ?? []) as $test)
            <li>{{ $test->name ?? '-' }}</li>
        @empty
            <li>No tests recorded</li>
        @endforelse
    </ul>
</div>

<div class="signature">
    <div class="signature-line">Authorized Signature</div>
</div>

<div class="footer">
    This is a system generated document.
</div>

</body>
</html>