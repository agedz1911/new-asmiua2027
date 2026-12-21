<!DOCTYPE html>
<html data-theme="notasocks" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $webSetting?->site_description ?? '' }}" />
    <meta name="keywords" content="{{ implode(', ', $webSetting?->site_keywords ?? []) }}" />
    <meta name="author" content="AV-PRO" />
    <link rel="shortcut icon" href="{{ $webSetting?->site_favicon ? Storage::disk('public')->url($webSetting->site_favicon) : asset('assets/images/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    <script src="https://kit.fontawesome.com/42b626dc7a.js" crossorigin="anonymous"></script>
</head>

<body>
    <livewire:header />
    {{ $slot }}
    <livewire:footer />

    @livewireScripts
</body>

</html>