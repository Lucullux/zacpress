<html>

    <head>
        <title>Mission Control | Zacpress - {{ $title ?? 'your mother\'s favorite CMS'}}</title>
    </head>

    <body>

        @include('admin.partials.header')
        
        <main>
            @yield('content')
        </main>

    </body>

</html>