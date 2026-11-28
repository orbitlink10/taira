<!DOCTYPE html>
<html class="no-js" lang="en-KE">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#094ca2">

    {{-- Local (Kenya) SEO signals --}}
    <meta name="geo.region" content="KE">
    <meta name="geo.placename" content="Nairobi, Kenya">
    <meta name="geo.position" content="-1.292066;36.821946">
    <meta name="ICBM" content="-1.292066, 36.821946">

    <title>
        @section('title')
        Taira - Networking Equipment in Kenya
        @show
    </title>

    <meta name="description" content="@yield('meta_description', get_option('hero_header_description'))">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <link rel="canonical" href="@yield('canonical', canonical_url())" />

    @section('social-meta')
    <!-- Open Graph Meta Tags -->
    <meta property="og:locale" content="en_KE" />
    <meta property="og:site_name" content="Taira" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="@yield('og_title', get_option('hero_header_title'))" />
    <meta property="og:description" content="@yield('og_description', get_option('hero_header_description'))" />
    <meta property="og:url" content="@yield('og_url', canonical_url())" />
    <meta property="og:image" content="@yield('og_image', url('/').'/lucare/assets/imgs/theme/og-default.png')" />

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('twitter_title', get_option('hero_header_title'))" />
    <meta name="twitter:description" content="@yield('twitter_description', get_option('hero_header_description'))" />
    <meta name="twitter:image" content="@yield('twitter_image', url('/').'/lucare/assets/imgs/theme/og-default.png')" />
    @show

    <!-- Favicons -->
    @php $favicon = get_option('favicon'); @endphp
    <link rel="apple-touch-icon" sizes="180x180" href="{{ (!empty($favicon) && $favicon !== 'favicon') ? $favicon : '/favicon.ico' }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ (!empty($favicon) && $favicon !== 'favicon') ? $favicon : '/favicon.ico' }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ (!empty($favicon) && $favicon !== 'favicon') ? $favicon : '/favicon.ico' }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ (!empty($favicon) && $favicon !== 'favicon') ? $favicon : '/favicon.ico' }}">
    <meta name="msapplication-TileImage" content="{{ (!empty($favicon) && $favicon !== 'favicon') ? $favicon : '/favicon.ico' }}">

    <!-- Preload Critical CSS -->
    <link rel="preload" href="{{ url('/') }}/lucare/assets/css/main.css?v=3.4" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" as="style">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ url('/') }}/lucare/assets/css/main.css?v=3.4">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('/') }}/lucare/assets/css/style.css">

    <style>
        .page-header.breadcrumb-wrap { background: #fff; border-bottom: 1px solid #eceff4; }
        .tawa-breadcrumbs .breadcrumb { display: flex; flex-wrap: wrap; align-items: center; list-style: none; padding: 0; margin: 0; gap: 8px 0; text-transform: none; font-size: 14px; line-height: 1.6; }
        .tawa-breadcrumbs .breadcrumb-item { display: inline-flex; align-items: baseline; margin: 0; padding: 0; color: #253d4e; }
        .tawa-breadcrumbs .breadcrumb-item + .breadcrumb-item::before { content: "/"; float: none; padding: 0 12px; color: #253d4e; }
        .tawa-breadcrumbs .breadcrumb-item a { color: #6e6e6e; text-decoration: none; }
        .tawa-breadcrumbs .breadcrumb-item a:hover { color: #088178; text-decoration: underline; }

        /* Bootstrap modal support (theme only ships .custom-modal, not .modal) */
        .modal { display: none; }
        .modal.show { display: block; position: fixed; top: 0; left: 0; z-index: 1055; width: 100%; height: 100%; overflow-x: hidden; overflow-y: auto; outline: 0; }
        .modal-dialog { position: relative; width: auto; margin: 1.75rem auto; max-width: 500px; }
        .modal-content { position: relative; display: flex; flex-direction: column; width: 100%; background-color: #fff; border-radius: 0.3rem; box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.15); }
        .modal-header { display: flex; align-items: center; justify-content: space-between; padding: 1rem; border-bottom: 1px solid #dee2e6; }
        .modal-body { padding: 1rem; }
        .modal-backdrop { position: fixed; top: 0; left: 0; z-index: 1050; width: 100vw; height: 100vh; background-color: #000; opacity: 0.5; }
    </style>

    <!-- Site-wide JSON-LD: Organization + WebSite -->
    @php
        $siteLogo = get_option('logo');
        $hasLogo = !empty($siteLogo) && $siteLogo !== 'logo';
    @endphp
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Organization",
                "@id": "{{ url('/') }}#organization",
                "name": "Taira",
                "url": "{{ url('/') }}",
                @if($hasLogo)"logo": "{{ $siteLogo }}",@endif
                "description": "{{ get_option('hero_header_description') }}",
                "email": "{{ get_option('contact_email') }}",
                "telephone": "{{ get_option('contact_phone') }}",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "{{ get_option('address') }}",
                    "addressLocality": "Nairobi",
                    "addressCountry": "KE"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "{{ get_option('contact_phone') }}",
                    "contactType": "sales",
                    "email": "{{ get_option('contact_email') }}",
                    "areaServed": "KE"
                },
                "sameAs": [
                    "{{ get_option('facebook') }}",
                    "{{ get_option('twitter') }}",
                    "{{ get_option('instagram') }}",
                    "{{ get_option('linkedin') }}"
                ]
            },
            {
                "@type": "WebSite",
                "@id": "{{ url('/') }}#website",
                "url": "{{ url('/') }}",
                "name": "Taira",
                "publisher": { "@id": "{{ url('/') }}#organization" },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": { "@type": "EntryPoint", "urlTemplate": "{{ url('/shop') }}?q={search_term_string}" },
                    "query-input": "required name=search_term_string"
                }
            }
        ]
    }
    </script>

    @stack('meta')
    @yield('styles')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('lucare/assets/css/taira.css') }}?v=1">
</head>


<body class="taira-storefront">
@include('theme.lucare.layouts.navigation')
<main class="main">
@include('flash_msg')
