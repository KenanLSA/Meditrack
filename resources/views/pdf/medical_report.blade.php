<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Report</title>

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

        .field {
            margin-bottom: 10px;
        }

        .field-label {
            font-weight: bold;
            margin-bottom: 4px;
            display: block;
        }

        .box {
            border: 1px solid #cfcfcf;
            padding: 8px 10px;
            background: #fafafa;
            min-height: 28px;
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
    $patient = $medical_report->appointment->patient ?? null;
@endphp

<table class="header">
    <tr>
        <td style="text-align: left;">
            <img src="/resources/js/assets/images/Purahoo_logo.png" class="logo" alt="Logo">

        </td>
    </tr>
</table>

<div class="title">
    <h1>MEDICAL REPORT</h1>
</div>

<div class="date">
    Date: {{ $medical_report->created_at ? $medical_report->created_at->format('d/m/Y') : '-' }}
</div>

<div class="section">
    <div class="section-title">Patient Details</div>

    <table class="details">
        <tr>
            <td>
                <div class="label">Patient Name</div>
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
    <div class="section-title">Medical Findings</div>

    <div class="field">
        <span class="field-label">Consultation For</span>
        <div class="box">{{ $medical_report->consultation_for ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Medical History</span>
        <div class="box">{{ $medical_report->medical_history ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Examination</span>
        <div class="box">{{ $medical_report->examination ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Investigations</span>
        <div class="box">{{ $medical_report->investigations ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Ultrasound</span>
        <div class="box">{{ $medical_report->ultrasound ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Diagnosis</span>
        <div class="box">{{ $medical_report->diagnosis ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Prescription</span>
        <div class="box">{{ $medical_report->prescription ?? '-' }}</div>
    </div>

    <div class="field">
        <span class="field-label">Plan</span>
        <div class="box">{{ $medical_report->plan ?? '-' }}</div>
    </div>
</div>

<div class="signature">
    <div class="signature-line">Authorized Signature</div>
</div>

<div class="footer">
    This is a system generated document.
</div>

</body>
</html>