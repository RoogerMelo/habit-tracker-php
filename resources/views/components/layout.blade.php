<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{Config('app.name')}}
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-[#a5e5de]">

    {{--Header--}}
    <x-header/>

    <!-- Esse comment aparece -->
    {{ $slot }}

    <!-- Aqui termina o slot -->
    {{--Footer--}}
    <x-footer/>

</body>
</html>