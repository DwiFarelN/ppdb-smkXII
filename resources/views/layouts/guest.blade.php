<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>PPDB | SMKS Antartika 1 Sidoarjo</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    </head>
    <body class="bg-[#050505] text-white antialiased overflow-x-hidden">
        <div class="min-h-screen font-sans text-white">
            {{ $slot }}
        </div>
    </body>
</html>