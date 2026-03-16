<!DOCTYPE html>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice - {{ $invoice->appointment->reference }}</title>
    <style>
        *, *:before, *:after {
            box-sizing: border-box;
            padding: 0;
            margin: 0;

            font-family: Avenir, "Noto Sans Syriac", sans-serif;
        }

        body {
            padding: 1.8rem;
        }

    </style>
</head>
<body>
    <img src="/resources/js/assets/images/Purahoo_logo.png" style="width: 50%; height: auto;">

    <br/><br/><br/>

    <h3 style="text-align: center">Invoice</h3>

    <br/><br/>

    <h4>Date: <span style="font-weight: normal">{{ $invoice->created_at->format('d/m/Y') }}</span></h4>

    <br/>

    <h4> Patient: <span style="font-weight: normal">{{ $invoice->appointment->patient->first_name.' '.$invoice->appointment->patient->last_name }}</span></h4>


    <br/><br/>

    <h4>Consultation Fee</h4>
    <p>Rs {{ $invoice->consultation_fee }}</p>

    <br/>

    <h4>Selected Medical tests</h4>

    <br/>

    <ul style="padding-left: 1.6rem">
        @foreach($invoice->tests as $test)
            <li>
                {{ $test->name }}
            </li>
        @endforeach
    </ul>

    <br/>

    <h4>Additional Services</h4>

    <br/>

    <p>{{ $invoice->additional_services ?? '-' }}</p>

</body>
</html>
