<!DOCTYPE html>
<html lang="fa" dir="rtl" class="h-100"
      xmlns:og="http://ogp.me/ns#"
      xmlns:article="http://ogp.me/ns/article#"
      xmlns:book="http://ogp.me/ns/book#"
      xmlns:profile="http://ogp.me/ns/profile#"
      xmlns:video="http://ogp.me/ns/video#"
      xmlns:product="http://ogp.me/ns/product#"
      xmlns:content="http://purl.org/rss/1.0/modules/content/"
      xmlns:dc="http://purl.org/dc/terms/"
      xmlns:foaf="http://xmlns.com/foaf/0.1/"
      xmlns:rdfs="http://www.w3.org/2000/01/rdf-schema#"
      xmlns:sioc="http://rdfs.org/sioc/ns#"
      xmlns:sioct="http://rdfs.org/sioc/types#"
      xmlns:skos="http://www.w3.org/2004/02/skos/core#"
      xmlns:xsd="http://www.w3.org/2001/XMLSchema#"
      xmlns:schema="http://schema.org/">
<head>
    @include('client.layouts.meta')

    @include('client.layouts.links')

    <title>@yield('title')</title>

    @yield('styles')
</head>
<body class="d-flex h-100 text-center ">
    <div class="container-fluid d-flex w-100 h-100 p-3 mx-auto flex-column text-bg-dark">
        @include('client.layouts.header')

        @yield('wrapper')
        
        @include('client.layouts.footer')
    </div>

    @include('client.layouts.scripts')
    @yield('scripts')
    </body>
</html>