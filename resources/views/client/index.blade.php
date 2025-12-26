@extends('client.layouts.master')

@section('title','آیپی چی')

@section('wrapper')
        <main class="px-3">
            <div class="container-fluid mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <h1 class="clientIp" id="clientIp">
                            <a href="#" id="copyButton" title="کپی کنید"><i style="color: white;font-size: 20px" class="fas fa-solid fa-copy"></i></a> {{ $clientIp }}
                        </h1>
                    </div>
                    <div class="col-md-4"></div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card glass-card" style="border: none">
                            <div class="card-body">
                                <div id="ip-info" class="mt-3">
                                    <p>کشور شما: <span><strong>{{ $countryName }}&nbsp;<img src="{{ $countryImage }}"></strong></span></p>
                                    <p>قاره: <span><strong>{{ $continentNameFa }}</strong></span></p>
                                    <p>سرویس دهنده: <span><strong>{{ $autonomousSystemOrganization }}</strong></span></p>
                                    <p>کلاس آی پی: <span><strong>{{ $prefix }}</strong></span></p>
                                    <p>عرض جغرافیایی: <span><strong>{{ $latitude }}</strong></span></p>
                                    <p>طول جغرافیایی: <span><strong>{{ $longitude }}</strong></span></p> 
                                </div><br>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card glass-card" style="border: none">
                            <div id="jsonBox" class="card-body">
                                <div class="wrapper">
                                    <pre id="jsonOutput"></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
@endsection

@section('scripts')
    <script>
    var countryName = {!! json_encode($countryName) !!};
    var continentName = {!! json_encode($continentName) !!};
    var autonomousSystemOrganization = {!! json_encode($autonomousSystemOrganization) !!};
    var prefix = {!! json_encode($prefix) !!};
    var latitude = {!! json_encode($latitude) !!};
    var longitude = {!! json_encode($longitude) !!};
    var countryCode = {!! json_encode($countryCode) !!}

    function formatAndColorJSON(json) {
        // Parse the JSON string into an object
        var obj = JSON.parse(json);

        // Convert the object back into a formatted JSON string
        var formattedJSON = JSON.stringify(obj, null, 4);

        // Replace certain JSON tokens with HTML spans for color
        formattedJSON = formattedJSON.replace(/("[\w]+":)/g, '<span class="json-key">$1</span>');
        formattedJSON = formattedJSON.replace(/(:\s*"[^"]*")/g, '<span class="json-value">$1</span>');
        formattedJSON = formattedJSON.replace(/(:\s*\d+)/g, '<span class="json-number">$1</span>');

        // Output the result to the pre tag
        document.getElementById("jsonOutput").innerHTML = formattedJSON;
    }

    // Create an object using variables
    var dataObject = {
        countryName: countryName,
        countryCode: countryCode,
        continentName: continentName,
        autonomousSystemOrganization: autonomousSystemOrganization,
        prefix: prefix,
        latitude: latitude,
        longitude: longitude,
       
    };

    // Convert the object to a JSON string
    var jsonString = JSON.stringify(dataObject);

    // Call the function with the JSON string
    formatAndColorJSON(jsonString);
    </script>
@endsection

