<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>StudyCraft Student</title>

@vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100">

@include('partials.student-sidebar')

<div class="ml-64">

@include('partials.student-navbar')

<main class="p-8">

{{ $slot }}

</main>

</div>

</body>

</html>