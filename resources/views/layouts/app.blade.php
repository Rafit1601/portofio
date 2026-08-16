<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="VUN DARA - IT Student Portfolio">

    <title>
        @yield('title', 'VUN DARA | Portfolio')
    </title>

    <!-- Google Font -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Portfolio CSS -->
    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>

<body>

    @yield('content')


    <!-- Portfolio JS -->
    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>