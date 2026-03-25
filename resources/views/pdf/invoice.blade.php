<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice - {{ $invoice->appointment->reference ?? 'N/A' }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        body {
            font-size: 12px;
            color: #222;
            padding: 28px;
        }

        .header {
            width: 100%;
            margin-bottom: 30px;
        }

        .header-table,
        .details-table,
        .items-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
        }

        .logo {
            width: 180px;
            height: auto;
        }

        .title-box {
            text-align: right;
        }

        .title-box h1 {
            font-size: 28px;
            color: #0b4f6c;
            margin-bottom: 8px;
        }

        .title-box p {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #0b4f6c;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #d9d9d9;
        }

        .details-wrapper {
            margin-bottom: 25px;
        }

        .details-table td {
            width: 50%;
            vertical-align: top;
            padding: 8px 10px;
        }

        .label {
            font-weight: bold;
            color: #444;
            margin-bottom: 3px;
        }

        .value {
            color: #111;
        }

        .items-table {
            margin-top: 10px;
            margin-bottom: 25px;
        }

        .items-table th {
            background: #0b4f6c;
            color: #fff;
            text-align: left;
            padding: 10px;
            font-size: 12px;
        }

        .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 12px;
        }

        .items-table .text-right {
            text-align: right;
        }

        .summary-wrapper {
            width: 100%;
            margin-top: 10px;
        }

        .summary-table {
            width: 40%;
            margin-left: auto;
            border-collapse: collapse;
        }

        .summary-table td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .summary-table .label-cell {
            font-weight: bold;
            background: #f5f7fa;
        }

        .summary-table .total-row td {
            font-weight: bold;
            background: #eaf4f8;
            color: #0b4f6c;
        }

        .notes {
            margin-top: 30px;
        }

        .notes-box {
            border: 1px solid #ddd;
            padding: 12px;
            min-height: 60px;
            background: #fafafa;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>
<body>

    @php
        $patient = $invoice->appointment->patient ?? null;
        $tests = $invoice->tests ?? [];
        $consultationFee = (float) ($invoice->consultation_fee ?? 0);
        $testsTotal = collect($tests)->sum(function ($test) {
            return (float) ($test->price ?? 0);
        });
        $grandTotal = $consultationFee + $testsTotal;
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 50%;">
                    <img src="/resources/js/assets/images/Purahoo_logo.png" style="width: 50%; height: auto;">

                </td>
                <td class="title-box" style="width: 50%;">
                    <h1>INVOICE</h1>
                    <p><strong>Invoice Ref:</strong> {{ $invoice->appointment->reference ?? 'N/A' }}</p>
                    <p><strong>Date:</strong> {{ $invoice->created_at ? $invoice->created_at->format('d/m/Y') : '-' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="details-wrapper">
        <div class="section-title">Client Details</div>
        <table class="details-table">
            <tr>
                <td>
                    <div class="label">Patient Name</div>
                    <div class="value">
                        {{ trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? '')) ?: '-' }}
                    </div>
                </td>
                <td>
                    <div class="label">Reference</div>
                    <div class="value">{{ $invoice->appointment->reference ?? '-' }}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Email</div>
                    <div class="value">{{ $patient->email ?? '-' }}</div>
                </td>
                <td>
                    <div class="label">Phone</div>
                    <div class="value">{{ $patient->phone ?? $patient->mobile ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Invoice Items</div>
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 8%;">#</th>
                <th style="width: 62%;">Description</th>
                <th style="width: 30%;" class="text-right">Amount (Rs)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Consultation Fee</td>
                <td class="text-right">{{ number_format($consultationFee, 2) }}</td>
            </tr>

            @forelse($tests as $index => $test)
                <tr>
                    <td>{{ $index + 2 }}</td>
                    <td>Medical Test - {{ $test->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format((float) ($test->price ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td>2</td>
                    <td>No medical tests selected</td>
                    <td class="text-right">0.00</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Additional Services</div>
    <div class="notes-box">
        {{ $invoice->additional_services ?: 'No additional services' }}
    </div>

    <div class="summary-wrapper">
        <table class="summary-table">
            <tr>
                <td class="label-cell">Consultation Fee</td>
                <td class="text-right">{{ number_format($consultationFee, 2) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Medical Tests Total</td>
                <td class="text-right">{{ number_format($testsTotal, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total</td>
                <td class="text-right">Rs {{ number_format($grandTotal, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Thank you
    </div>

</body>
</html>