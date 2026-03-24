<!DOCTYPE html>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultation</title>
    <style>
        *, *:before, *:after {
            box-sizing: border-box;
            padding: 0;
            margin: 0;

            font-family: Avenir, "Noto Sans Syriac", sans-serif;
        }

        html, body {
            position: relative;
            width: 100vw;
        }

        body {
            padding: 1.8rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left !important;
            background-color: #eee;
            font-size: x-small;
        }

        th, td {
            border: 1px solid gray;
            padding: 8px;
        }

    </style>
</head>
<body>
    <img src="/resources/js/assets/images/Purahoo_logo.png" style="width: 50%; height: auto;">

    <br/><br/><br/>
    
    <h4 style="text-align: center;">Consultation</h4>

    <br>

    <table class="w-full">
        <thead>
            <tr>
                <th style="width: 50%;">Gravida/Parity</th>
                <th>LMP</th>
            </tr>
            
        </thead>
        <tbody>
            <tr">
                <td style="min-height: 100px;">{{ $consultation->gravida_parity ?? '-' }}</td>
                <td style="min-height: 100px;">{{ $consultation->lmp ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <table class="w-full">
        <thead>
            <tr>
                <th style="width: 50%;">Surgical History</th>
                <th>Medical / Drug history/ Allergy</th>
            </tr>
            
        </thead>
        <tbody>
            <tr>
                <td style="min-height: 100px;">{{ $consultation->surgical_history ?? '-' }}</td>
                <td style="min-height: 100px;">{{ $consultation->allergy ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

        

    <br><br>

    <table class="w-full">
        <thead>
            <tr>
                <th>Presenting Complaint</th>
            </tr>
            
        </thead>
        <tbody>
            <tr>
                <td style="min-height: 100px;">{{ $consultation->presenting_complaint ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <!-- Examination -->

    <h5>Examination</h5>

    <br>

    <table>
        <tbody>
            <tr>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Weight </span>
                    {{ $consultation->weight ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Height </span>
                    {{ $consultation->height ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">BMI </span>
                    {{ $consultation->bmi ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Blood Pressure </span>
                    {{ $consultation->blood_pressure ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Pulse </span>
                    {{ $consultation->pulse ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Blood Glucose </span>
                    {{ $consultation->blood_glucose ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Dental Care</span>
                    {{ $consultation->dental_care ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Breast</span>
                    {{ $consultation->breast ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Thyroid Examination</span>
                    {{ $consultation->thyroid_examination ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Cardiovascular System</span>
                    {{ $consultation->cardiovascular_system ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">Respiratory System</span>
                    {{ $consultation->respiratory_system ?? '-' }}
                </td>
                <td style="width: 33%">
                    <span style="font-size: x-small; font-weight: bold;">CNS</span>
                    {{ $consultation->cns ?? '-' }}
                </td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <!-- ----------- -->

    <table class="w-full">
        <thead>
            <tr>
                <th style="width: 50%;">Abdominal examination</th>
                <th>Per Speculum / Vaginal examination</th>
            </tr>
            
        </thead>
        <tbody>
            <tr>
                <td style="min-height: 100px;">{{ $consultation->abdominal_examination ?? '-' }}</td>
                <td style="min-height: 100px;">{{ $consultation->vaginal_examination ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <!-- Screening investigation -->
    
    <h5>Screening Investigation</h5>

    <br>

    <table>
        <tbody>
            <tr>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">Blood Group</span>
                    {{ $consultation->blood_group ?? '-' }}
                </td>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">Hb</span>
                    {{ $consultation->hb ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">VDRL/TPHA</span>
                    {{ $consultation->vdrl ?? '-' }}
                </td>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">HIV</span>
                    {{ $consultation->hiv ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">Hepatitis B/C</span>
                    {{ $consultation->hepatitis ?? '-' }}
                </td>
                <td style="width: 50%">
                    <span style="font-size: x-small; font-weight: bold;">Others</span>
                    {{ $consultation->others ?? '-' }}
                </td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <!-- ------ -->
    <table class="w-full">
        <thead>
            <tr>
                <th style="width: 50%;">Ultrasound</th>
                <th>Diagnosis</th>
            </tr>
            
        </thead>
        <tbody>
            <tr>
                <td style="min-height: 100px;">{{ $consultation->ultrasound ?? '-' }}</td>
                <td style="min-height: 100px;">{{ $consultation->diagnosis ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <table class="w-full">
        <thead>
            <tr>
                <th>Treatment Plan</th>
            </tr>
            
        </thead>
        <tbody>
            <tr>
                <td style="min-height: 100px;">{{ $consultation->treatment_plan ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
