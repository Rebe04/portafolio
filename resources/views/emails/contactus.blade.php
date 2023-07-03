<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact Us</title>
        <!-- Fonts -->
        <link rel="stylesheet" href="'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap'">

        <!-- Styles -->
        @livewireStyles

        <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
            </style>

        {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
        <script src="{{ asset('js/app.js') }}" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link rel="stylesheet" href="{{asset('vendor/FlexSlider/flexslider.css')}}">
</head>
<body style="font-family: Roboto, Helvetica, sans-serif;">
    <div style="margin: 0 16px 0 16px; width: 714px; border: 0.25px solid #C6D3D9;">
        <div style="background-color: #222741; font-size: 24px; padding: 40px;">
            <h1 style="color: #fff; font-weight: 600;">Nuevo Contacto</h1>
        </div>
    <div style="padding: 40px; color: #2A2E30">
        <p class="text-xl font-bold mb-cci-24">Tienes una nueva Solicitud de Contacto</p>
        <p class="mb-cci-16"><strong >Name: </strong>{{$contact['name']}}</p>
        <p class="mb-cci-16">
            <strong>Email: </strong>{{$contact['email']}}
        </p>
        <p class="mb-cci-16">
            <strong>Subject: </strong>{{$contact['subject']}}
        </p>
        <p>
        <strong>Messagge: </strong> {{$contact['message']}}
        </p>
    </div>
    </div>
</body>
</html>
