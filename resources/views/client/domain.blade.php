@extends('client.layouts.master')

@section('title','آیپی چی')

@section('wrapper')
        <main class="px-3">
            <div class="container-fluid mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h1 class="clientIp" id="clientIp">
                            <a href="#" id="copyButton" title="کپی کنید"><i class="fa-solid fa-copy"></i></a> {{ $clientIp }}
                        </h1>
                    </div>
                    @if(Session::has('nons'))
                    <div class="col-md-12">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ Session::get('nons') }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-6">
                        <div class="card glass-card" style="border: none">
                            <div class="card-body">
                                <div id="ip-info" class="mt-3">
                                    <p>آیپی: <span><strong>{{ $ipDomain }}</strong></span></p>
                                    <p>هاست: <span><strong>{{ $hostDomain }}</strong></span></p>
                                    <p>مدت زمان اعتبار: <span><strong>{{ $ttlDomain }}</strong></span></p>
                                    <p>نوع: <span><strong>{{ $typeDomain }}</strong></span></p>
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
    var host = {!! json_encode($hostDomain) !!};
    var ttl = {!! json_encode($ttlDomain) !!};
    var ip = {!! json_encode($ipDomain) !!};
    var type = {!! json_encode($typeDomain) !!};
    var nameServers = {!! json_encode($nameServerCleanedValues) !!};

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
        host: host,
        ttl: ttl,
        ip: ip,
        type: type, 
        nameServers
    };

    // Convert the object to a JSON string
    var jsonString = JSON.stringify(dataObject);

    // Call the function with the JSON string
    formatAndColorJSON(jsonString);
    </script>
@endsection

