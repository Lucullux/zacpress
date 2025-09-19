<html>

    <head>
        <title>Zacpress - {{ $title ?? 'your mother\'s favorite CMS'}}</title>
    </head>

    <body>

        @include('partials.header')
        
        <main>
            @yield('content')
        </main>

    </body>

</html>