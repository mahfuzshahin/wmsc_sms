<!DOCTYPE html>

<html>

<head>

    <title>PMSASDS</title>

</head>

<body>



    <h3>Dear {{ $user->user->name }}, </h3>

    <p>{{ $body['message_body'] }}</p>



    <p>Thank you</p>
    <br>
    <p>[N.B: This message has been sent from PMASDS Portal]</p>

</body>

</html>