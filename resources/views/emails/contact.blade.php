<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Pesan Baru dari {{ $contact['name'] }}</h2>
    <p><strong>No Whatsapp:</strong> {{ $contact['phone'] }}</p>
    <p><strong>Email:</strong> {{ $contact['email'] }}</p>
    <p><strong>Subjek:</strong> {{ $contact['subject'] }}</p>
    <p><strong>Pesan:</strong></p>
    <p>{{ $contact['pesan'] }}</p>
</body>
</html>
