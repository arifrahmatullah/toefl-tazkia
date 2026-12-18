<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TOEFL Prediction Test — Language Center Universitas Tazkia">
    <title>{{ isset($title) ? $title.' · ' : '' }}TOEFL Test · Universitas Tazkia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-tazkia-icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased selection:bg-accent selection:text-paper">
    {{ $slot }}
</body>
</html>
