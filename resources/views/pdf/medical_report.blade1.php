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

{{ $medical_report }}

</body>
</html>
