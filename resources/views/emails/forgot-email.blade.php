<!DOCTYPE html>
<html>

<head>
    <title>{{ $data['subject'] }}</title>
</head>

<body>
    <p>Hallo {{ $data['name'] }},</p>
    <p>{{ $data['message'] }}</p>
    <a href="{{ $data['link'] }}">{{ $data['link'] }}</a>
    <p>Thank you!</p>
</body>

</html>
