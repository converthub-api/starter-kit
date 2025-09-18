<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Free File Conversion Web App</title>
    <meta name="description" content="{{ config('app.name') }} - Convert files easily. Free, open-source web app powered by ConvertHub API. Support for 800+ format pairs.">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Free File Conversion Web App | {{ config('app.name') }}">
    <meta property="og:description" content="{{ config('app.name') }} - Convert files easily. Free, open-source web app powered by ConvertHub API. Support for 800+ format pairs.">
    <meta property="og:image" content="{{ asset('images/image.png') }}">
    <meta property="og:image:alt" content="{{ config('app.name') }} - Free File Conversion Web App">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="en_US">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="Free File Conversion Web App | {{ config('app.name') }}">
    <meta name="twitter:description" content="{{ config('app.name') }} - Convert files easily. Free, open-source web app powered by ConvertHub API. Support for 800+ format pairs.">
    <meta name="twitter:image" content="{{ asset('images/image.png') }}">
    <meta name="twitter:image:alt" content="{{ config('app.name') }} - Free File Conversion Web App">
    <meta name="twitter:site" content="@convert_hub">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</head>
<body class="antialiased bg-gray-50">
    <!-- GitHub Corner -->
    <a href="https://github.com/converthub-api/starter-kit" class="github-corner hidden sm:block" aria-label="View source on GitHub">
        <svg width="80" height="80" viewBox="0 0 250 250" style="fill:#151513; color:#fff; position: absolute; top: 0; border: 0; right: 0;" aria-hidden="true">
            <path d="M0,0 L115,115 L130,115 L142,142 L250,250 L250,0 Z"></path>
            <path d="M128.3,109.0 C113.8,99.7 119.0,89.6 119.0,89.6 C122.0,82.7 120.5,78.6 120.5,78.6 C119.2,72.0 123.4,76.3 123.4,76.3 C127.3,80.9 125.5,87.3 125.5,87.3 C122.9,97.6 130.6,101.9 134.4,103.2" fill="currentColor" style="transform-origin: 130px 106px;" class="octo-arm"></path>
            <path d="M115.0,115.0 C114.9,115.1 118.7,116.5 119.8,115.4 L133.7,101.6 C136.9,99.2 139.9,98.4 142.2,98.6 C133.8,88.0 127.5,74.4 143.8,58.0 C148.5,53.4 154.0,51.2 159.7,51.0 C160.3,49.4 163.2,43.6 171.4,40.1 C171.4,40.1 176.1,42.5 178.8,56.2 C183.1,58.6 187.2,61.8 190.9,65.4 C194.5,69.0 197.7,73.2 200.1,77.6 C213.8,80.2 216.3,84.9 216.3,84.9 C212.7,93.1 206.9,96.0 205.4,96.6 C205.1,102.4 203.0,107.8 198.3,112.5 C181.9,128.9 168.3,122.5 157.7,114.1 C157.9,116.9 156.7,120.9 152.7,124.9 L141.0,136.5 C139.8,137.7 141.6,141.9 141.8,141.8 Z" fill="currentColor" class="octo-body"></path>
        </svg>
    </a>
    <style>
        .github-corner:hover .octo-arm{animation:octocat-wave 560ms ease-in-out}
        @keyframes octocat-wave{0%,100%{transform:rotate(0)}20%,60%{transform:rotate(-25deg)}40%,80%{transform:rotate(10deg)}}
        @media (max-width:500px){.github-corner:hover .octo-arm{animation:none}.github-corner .octo-arm{animation:octocat-wave 560ms ease-in-out}}
    </style>

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200" x-data="{ mobileMenu: false }">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <svg class="h-6 w-6 sm:h-8 sm:w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="ml-2 text-lg sm:text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="sm:hidden">
                    <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500" aria-controls="mobile-menu" aria-expanded="false" @click="mobileMenu = !mobileMenu">

                        <span class="sr-only">Open main menu</span>

                        <svg x-show="!mobileMenu" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        <svg x-show="mobileMenu" x-cloak class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>

                    </button>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:space-x-4">

                    <a class="github-button px-3 py-2" href="https://github.com/converthub-api/starter-kit" data-color-scheme="no-preference: light; light: light; dark: dark;" data-icon="octicon-star" data-size="large" data-show-count="true" aria-label="Star converthub-api/starter-kit on GitHub">Star</a>

                    <a href="https://github.com/converthub-api/starter-kit" target="_blank" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                        GitHub
                    </a>
                    <a href="https://converthub.com/api/docs" target="_blank" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                        API Docs
                    </a>
                    <a href="#formats" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                        Supported Formats
                    </a>
                </div>
            </div>

            <!-- Mobile menu -->
            <div class="sm:hidden" id="mobile-menu" x-show="mobileMenu" x-cloak x-transition>
                <div class="pt-2 pb-3 space-y-1">
                    <a href="https://github.com/converthub-api/starter-kit" target="_blank" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                        GitHub
                    </a>
                    <a href="https://converthub.com/api/docs" target="_blank" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                        API Docs
                    </a>
                    <a href="#formats" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                        Supported Formats
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-teal-50">
            <div class="max-w-7xl mx-auto">
                <div class="relative z-10 pb-8 sm:pb-10 md:pb-12 lg:max-w-2xl lg:w-full lg:pb-16">
                    <div class="pt-6 mx-auto max-w-7xl px-4 sm:pt-10 sm:px-6 md:pt-12 lg:pt-14 lg:px-8">
                        <div class="text-center lg:text-left">
                            <h1 class="text-2xl tracking-tight font-extrabold text-gray-900 sm:text-3xl md:text-4xl lg:text-5xl">
                                <span class="block">Convert Files</span>
                                <span class="block text-emerald-600">Easily</span>
                            </h1>
                            <p class="mt-3 text-sm text-gray-500 sm:mt-4 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-4 lg:mx-0">
                                Free, open-source file conversion powered by ConvertHub API.
                            </p>
                            <div class="mt-4 sm:mt-5 flex justify-center lg:justify-start">
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-green-100 text-green-800">
                                        100% Free
                                    </span>
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-teal-100 text-teal-800">
                                        Open Source
                                    </span>
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-emerald-100 text-emerald-800">
                                        800+ Format Pairs
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
                <div class="h-40 sm:h-48 md:h-56 lg:w-full lg:h-full flex items-center justify-center p-4 sm:p-6">
                    <div class="relative scale-75 sm:scale-90 lg:scale-100">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-400 shadow-lg transform skew-y-0 -rotate-6 rounded-2xl sm:rounded-3xl"></div>
                        <div class="relative bg-white shadow-lg rounded-2xl sm:rounded-3xl p-4 sm:p-6">
                            <div class="flex justify-center items-center space-x-2 sm:space-x-3">
                                <div class="w-12 h-14 sm:w-14 sm:h-16 bg-red-500 rounded-lg flex items-center justify-center text-white font-bold text-xs sm:text-sm">PDF</div>
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                                <div class="w-12 h-14 sm:w-14 sm:h-16 bg-blue-500 rounded-lg flex items-center justify-center text-white font-bold text-xs sm:text-sm">DOCX</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Section -->
        <section class="py-12 bg-white" id="converter">
            <div class="px-4 sm:px-6 lg:px-8">
                <!-- Livewire File Converter Component -->
                @livewire('file-converter')
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-8 sm:py-12 bg-gray-50">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Features Grid -->
                <div class="grid grid-cols-1 gap-6 sm:gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="text-center">
                        <div class="flex justify-center">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 sm:h-12 sm:w-12 rounded-md bg-emerald-500 text-white">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="mt-3 text-base sm:text-lg font-medium text-gray-900">Fast Conversion</h3>
                        <p class="mt-2 text-xs sm:text-sm text-gray-500 px-2 sm:px-0">Lightning-fast file conversion powered by ConvertHub's optimized API</p>
                    </div>

                    <div class="text-center">
                        <div class="flex justify-center">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 sm:h-12 sm:w-12 rounded-md bg-emerald-500 text-white">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="mt-3 text-base sm:text-lg font-medium text-gray-900">Secure & Private</h3>
                        <p class="mt-2 text-xs sm:text-sm text-gray-500 px-2 sm:px-0">Files are automatically deleted after 24 hours. No data retention.</p>
                    </div>

                    <div class="text-center">
                        <div class="flex justify-center">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 sm:h-12 sm:w-12 rounded-md bg-emerald-500 text-white">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="mt-3 text-base sm:text-lg font-medium text-gray-900">800+ Format Pairs</h3>
                        <p class="mt-2 text-xs sm:text-sm text-gray-500 px-2 sm:px-0">Support for documents, images, videos, audio, and more</p>
                    </div>

                    <div class="text-center">
                        <div class="flex justify-center">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 sm:h-12 sm:w-12 rounded-md bg-emerald-500 text-white">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="mt-3 text-base sm:text-lg font-medium text-gray-900">Cloud Storage</h3>
                        <p class="mt-2 text-xs sm:text-sm text-gray-500 px-2 sm:px-0">AWS S3 and Cloudflare R2 integration for reliable file storage</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Formats Section -->
        <section class="py-8 sm:py-12 bg-gray-50" id="formats">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 lg:text-4xl">
                        Supported Formats
                    </h2>
                    <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500">
                        Convert between 800+ format pairs across multiple categories
                    </p>
                </div>

                <div class="mt-8 sm:mt-12 grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-2 lg:gap-8 lg:grid-cols-4">
                    <!-- Documents -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Documents</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">PDF, DOCX, TXT, RTF, HTML</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Images</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">JPG, PNG, GIF, WEBP, SVG</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Videos -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-red-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Videos</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">MP4, AVI, MOV, WMV, MKV</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Audio -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Audio</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">MP3, WAV, FLAC, AAC, OGG</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- eBooks -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-orange-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">eBooks</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">EPUB, MOBI, AZW3, FB2, LIT</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Archives -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-indigo-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Archives</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">ZIP, RAR, 7Z, TAR, GZ</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fonts -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-4 sm:p-5 lg:p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-pink-500 rounded-md p-2 sm:p-3">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900">Fonts</h3>
                                    <p class="mt-1 text-xs sm:text-sm text-gray-500">TTF, OTF, WOFF, WOFF2, EOT</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-emerald-700">
            <div class="max-w-2xl mx-auto text-center py-8 sm:py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white lg:text-4xl">
                    <span class="block">Ready to convert your files?</span>
                    <span class="block text-emerald-100 text-xl sm:text-2xl lg:text-3xl mt-2">Start now, it's free!</span>
                </h2>
                <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-center gap-3">
                    <div class="inline-flex rounded-md shadow">
                        <a href="#converter" class="inline-flex items-center justify-center px-4 sm:px-5 py-2 sm:py-3 border border-transparent text-sm sm:text-base font-medium rounded-md text-emerald-700 bg-white hover:bg-emerald-50 w-full sm:w-auto">
                            Start Converting
                        </a>
                    </div>
                    <div class="inline-flex">
                        <a href="https://github.com/converthub-api/starter-kit" target="_blank" class="inline-flex items-center justify-center px-4 sm:px-5 py-2 sm:py-3 border border-transparent text-sm sm:text-base font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-500 w-full sm:w-auto">
                            View on GitHub
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white">
        <div class="max-w-7xl mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 sm:gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 sm:h-8 sm:w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="ml-2 text-lg sm:text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
                    </div>
                    <p class="mt-4 text-gray-500 text-xs sm:text-sm">
                        Free, open-source file conversion powered by ConvertHub API. <br>Convert between 800+ formats.
                    </p>
                    <div class="mt-4 flex space-x-4 sm:space-x-6">
                        <a href="https://github.com/converthub-api" target="_blank" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">GitHub</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="https://x.com/convert_hub" target="_blank" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">X (Twitter)</span>
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-400 tracking-wider uppercase">Resources</h3>
                    <ul class="mt-4 space-y-3 sm:space-y-4">
                        <li>
                            <a href="https://converthub.com/api" target="_blank" class="text-sm sm:text-base text-gray-500 hover:text-gray-900">
                                ConvertHub API
                            </a>
                        </li>
                        <li>
                            <a href="https://converthub.com/api/docs" target="_blank" class="text-sm sm:text-base text-gray-500 hover:text-gray-900">
                                Documentation
                            </a>
                        </li>
                        <li>
                            <a href="#formats" class="text-sm sm:text-base text-gray-500 hover:text-gray-900">
                                Supported Formats
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-400 tracking-wider uppercase">Legal</h3>
                    <ul class="mt-4 space-y-3 sm:space-y-4">
                        <li>
                            <a href="https://github.com/converthub-api/starter-kit/blob/main/LICENSE" target="_blank" class="text-sm sm:text-base text-gray-500 hover:text-gray-900">
                                MIT License
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 border-t border-gray-200 pt-6 sm:pt-8">
                <p class="text-center text-xs text-gray-400">
                    &copy; 2024 ConvertHub.dev. All rights reserved. Powered by <a href="https://converthub.com" target="_blank" class="text-emerald-600 hover:text-emerald-500">ConvertHub</a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
