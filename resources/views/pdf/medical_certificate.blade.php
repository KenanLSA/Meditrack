<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Medical Certificate</title>
        <style>
            *, *:before, *:after {
                box-sizing: border-box;
                padding: 0;
                margin: 0;

                font-family: "Noto Sans Syriac", sans-serif;
            }

            body {
                padding: 1.8rem;
                font-size: small;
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

    <p>Date: <span class="user_data">{{ $medical_certificate->created_at->format('Y-m-d') }}</span></p>

    <br/>

    <p>
        This is to certify that Mrs./Ms.
        <span class="user_data">{{ $medical_certificate->appointment->patient->first_name }} {{ $medical_certificate->appointment->patient->last_name }}</span>

        <br/>

        NIC: <span>{{ $medical_certificate->appointment->patient->nic ?? '-' }}</span>

        <br/>

        Age: <span>{{ $medical_certificate->appointment->patient->age ?? '-' }}</span>

        <br/>

        Address: <span>{{ $medical_certificate->appointment->patient->address ?? '-' }}</span>

        <br/><br/>

        was examined by me on <span class="user_data">{{ $medical_certificate->appointment->date }}</span> and was found to be suffering from

        <br/>

        <p class="user_data">
            {{ $medical_certificate->diagnosis }}
        </p>

        <br/><br/>

        I therefore recommend <span class="user_data">{{ $medical_certificate->recommendations }}</span>.
    </p>

    <br/><br/>

    This Certificate is issued on the request of the patient for <span style="font-weight: bold">official purposes</span>.

    <br/><br/>


    </body>
</html>
