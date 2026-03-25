<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Invoice</title>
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
    <h3 style="text-align: center">Medical Certificate</h3>
    <br/><br/>
    <p>
        {{ $appointment->reference }}
        Patient, Ms <span class="user_data">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</span>
        bearing ID <span class="user_data">{{ $appointment->patient->nic ?? '-' }}</span>
        <br/>attended my consultation on <span class="user_data">{{ $appointment->date }}</span>.

        <br/><br/>

        She has been assessed and diagnosed <span class="user_data">{{ $medical_certificate->diagnosis }}</span>.

        <br/><br/>
        I therefore recommend <span class="user_data">{{ $medical_certificate->recommendations }}</span>.
    </p>

    <br/><br/><br/><br/>

    <p>Date: <span class="user_data">{{ $medical_certificate->created_at->format('Y-m-d') }}</span></p>
    </body>
</html>
