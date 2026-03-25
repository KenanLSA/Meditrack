<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultation</title>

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
            margin-bottom: 10px;
        }

        .title h1 {
            font-size: 20px;
            color: #1b5e7a;
            letter-spacing: 1px;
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

        .grid-2,
        .grid-3 {
            width: 100%;
            border-collapse: collapse;
        }

        .grid-2 td {
            width: 50%;
            vertical-align: top;
            padding: 0 8px 8px 0;
        }

        .grid-3 td {
            width: 33.33%;
            vertical-align: top;
            padding: 0 8px 8px 0;
        }

        .field {
            margin-bottom: 8px;
        }

        .field-label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .box {
            border: 1px solid #cfcfcf;
            background: #fafafa;
            padding: 8px 10px;
            min-height: 34px;
            word-wrap: break-word;
        }

        .box-sm {
            border: 1px solid #cfcfcf;
            background: #fafafa;
            padding: 7px 8px;
            min-height: 30px;
        }

        .vitals-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .vitals-table th {
            background: #1b5e7a;
            color: #fff;
            text-align: left;
            padding: 8px;
            font-size: 11px;
        }

        .vitals-table td {
            border: 1px solid #d9d9d9;
            padding: 8px;
            vertical-align: top;
        }

        .vitals-table tr:nth-child(even) td {
            background: #f8f8f8;
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

<table class="header">
    <tr>
        <td style="text-align: left;">
            <img src="/resources/js/assets/images/Purahoo_logo.png" class="logo" alt="Logo">

        </td>
    </tr>
</table>

<div class="title">
    <h1>CONSULTATION REPORT</h1>
</div>

<div class="section">
    <div class="section-title">History</div>

    <table class="grid-2">
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Gravida / Parity</span>
                    <div class="box">{{ $consultation->gravida_parity ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">LMP</span>
                    <div class="box">{{ $consultation->lmp ?? '-' }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Surgical History</span>
                    <div class="box">{{ $consultation->surgical_history ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Medical / Drug History / Allergy</span>
                    <div class="box">{{ $consultation->allergy ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="field">
        <span class="field-label">Presenting Complaint</span>
        <div class="box">{{ $consultation->presenting_complaint ?? '-' }}</div>
    </div>
</div>

<div class="section">
    <div class="section-title">General Examination</div>

    <table class="vitals-table">
        <thead>
            <tr>
                <th>Weight</th>
                <th>Height</th>
                <th>BMI</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $consultation->weight ?? '-' }}</td>
                <td>{{ $consultation->height ?? '-' }}</td>
                <td>{{ $consultation->bmi ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="vitals-table" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>Blood Pressure</th>
                <th>Pulse</th>
                <th>Blood Glucose</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $consultation->blood_pressure ?? '-' }}</td>
                <td>{{ $consultation->pulse ?? '-' }}</td>
                <td>{{ $consultation->blood_glucose ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="grid-3" style="margin-top: 10px;">
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Dental Care</span>
                    <div class="box-sm">{{ $consultation->dental_care ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Breast</span>
                    <div class="box-sm">{{ $consultation->breast ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Thyroid Examination</span>
                    <div class="box-sm">{{ $consultation->thyroid_examination ?? '-' }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Cardiovascular System</span>
                    <div class="box-sm">{{ $consultation->cardiovascular_system ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Respiratory System</span>
                    <div class="box-sm">{{ $consultation->respiratory_system ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">CNS</span>
                    <div class="box-sm">{{ $consultation->cns ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="grid-2" style="margin-top: 6px;">
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Abdominal Examination</span>
                    <div class="box">{{ $consultation->abdominal_examination ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Per Speculum / Vaginal Examination</span>
                    <div class="box">{{ $consultation->vaginal_examination ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Screening Investigation</div>

    <table class="vitals-table">
        <thead>
            <tr>
                <th>Blood Group</th>
                <th>Hb</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $consultation->blood_group ?? '-' }}</td>
                <td>{{ $consultation->hb ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="vitals-table" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>VDRL / TPHA</th>
                <th>HIV</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $consultation->vdrl ?? '-' }}</td>
                <td>{{ $consultation->hiv ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="vitals-table" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>Hepatitis B/C</th>
                <th>Others</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $consultation->hepatitis ?? '-' }}</td>
                <td>{{ $consultation->others ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="section">
    <div class="section-title">Clinical Summary</div>

    <table class="grid-2">
        <tr>
            <td>
                <div class="field">
                    <span class="field-label">Ultrasound</span>
                    <div class="box">{{ $consultation->ultrasound ?? '-' }}</div>
                </div>
            </td>
            <td>
                <div class="field">
                    <span class="field-label">Diagnosis</span>
                    <div class="box">{{ $consultation->diagnosis ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="field">
        <span class="field-label">Treatment Plan</span>
        <div class="box">{{ $consultation->treatment_plan ?? '-' }}</div>
    </div>
</div>

<div class="footer">
    This is a system generated document.
</div>

</body>
</html>