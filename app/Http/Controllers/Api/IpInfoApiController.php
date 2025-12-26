<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GeoIp2\Database\Reader;
use Illuminate\Support\Facades\Validator;
use Spatie\Dns\Support\Types;
use Spatie\Dns\Dns;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use App\Http\Controllers\IPCHIController;
use Session;
class IpInfoApiController extends IPCHIController
{
    public $baseUrl;
    public $clientIp;

    public function __construct()
    {
        $this->baseUrl = env('APP_URL');
        $this->clientIp = $_SERVER['REMOTE_ADDR'];
    }
    public function getInfo(Request $request)
    {
        $baseUrl = $this->baseUrl;
        $clientIp = $this->clientIp;

        $url = request()->url();
        $path = parse_url($url, PHP_URL_PATH);
        $pathSegments = explode('/', Str::of($path)->trim('/')->__toString());
        $lastSegment = last($pathSegments);
        $clientIp = $lastSegment;

        if (!is_null($clientIp)){
            if (filter_var($clientIp, FILTER_VALIDATE_IP)) {
                $reader = new Reader(public_path('assets/maxdb/GeoLite2-Country.mmdb'));
                $reader2 = new Reader(public_path('assets/maxdb/GeoLite2-ASN.mmdb'));
                $reader3 = new Reader(public_path('assets/maxdb/GeoLite2-City.mmdb'));

                $record = $reader->Country($clientIp);
                $record2 = $reader2->ASN($clientIp);
                $record3 = $reader3->City($clientIp);

                $countryCode = $record->country->isoCode;
                $countryName = $record->country->name;
                $continentName = $record->continent->name;

                $autonomousSystemOrganization = $record2->autonomousSystemOrganization;
                $network = $record2->network;
                $prefix = $record2->raw['prefix_len'];

                $latitude = $record3->location->latitude;
                $longitude = $record3->location->longitude;
                $time_zone = optional($record3->location)->time_zone;

                if($continentName == "Asia"){
                    $continentNameFa = "آسیا";
                }elseif($continentName == "Europe"){
                    $continentNameFa = "اروپا";
                }else{
                    $continentNameFa = "unknown";
                }

                $responseData = [
                    'clientIp' => $clientIp,
                    'continentNameFa' => $continentNameFa,
                    'time_zone' => $time_zone,
                    'longitude' => $longitude,
                    'latitude' => $latitude,
                    'prefix' => $prefix,
                    'network' => $network,
                    'autonomousSystemOrganization' => $autonomousSystemOrganization,
                    'continentName' => $continentName,
                    'countryName' => $countryName,
                    'countryCode' => $countryCode
                ];
            }else{
                $dns = new Dns();
                $domain = $clientIp;

                $responseData = $this->getWhois($domain);
                $responseData2 = str_replace("{", "",$responseData);
                $responseData3 = str_replace("}","",$responseData2);
                $exploded = explode(",", $responseData3);
                $exploded2 = explode("   ", $responseData3);

                $nameServerValues = [];
                $nameServerCleanedValues = [];

                foreach ($exploded2 as $value) {
                    if (strpos($value, 'Name Server') === 0) {
                        $nameServerValues[] = $value;
                        $nameServerCleanedValues[] = str_replace(["\u003Cbr /\u003E", "\r\n"], '', $value);
                    }
                }

                $nameServerCleanedValues = array_map(function ($item) {
                    return str_replace("\\r\\n", "", $item);
                }, $nameServerCleanedValues);

                if(count($nameServerCleanedValues) == 0){
                    $keyword = "nnserver:";

                    $position = strpos($responseData3, $keyword);

                    if ($position) {
                        $startPosition = $position + strlen($keyword);

                        $valueAfterKeyword = substr($responseData3, $startPosition);

                        $substring = " ";

                        $dataArray = explode($substring, $valueAfterKeyword);

                        $cleanedArray = array_map(function ($value) {
                            $cleanedValue = str_replace(["\t", "/\u003E\nnserver:\t", "\u003Cbr"], '', $value);

                            return $cleanedValue;
                        }, $dataArray);

                        // foreach ($cleanedArray as $value) {
                        //     if (strpos($value, $keyword) !== false) {
                        //         // Split the string and get the second part
                        //         $parts = explode(":", $value, 2);
                        //         if (isset($parts[1])) {
                        //             $customIrs = trim($parts[1]);
                        //         }
                        //         break;
                        //     }
                        // }

                        $cleanedArray = array_filter($cleanedArray);

                        $searchTerm = ".";
                        $foundResults = [];
                        foreach ($cleanedArray as $key => $value) {
                            if (strpos($value, $searchTerm) !== false) {
                                $cleanedValue = str_replace("/\u003E", "", $value);

                                $foundResults[] = $cleanedValue;
                            }
                        }


                        foreach ($foundResults as $key => $value) {
                            if (strpos($value, $keyword) !== false) {
                                $parts = explode(":", $value, 2);
                                if (isset($parts[1])) {
                                    $getNs = trim($parts[1]);
                                    array_push($nameServerValues,$getNs);
                                }
                                break;
                            }else{
                                array_push($nameServerValues,$value);
                            }
                        }

                        /*
                        foreach($foundResults as $res){
                            array_push($nameServerValues,$res);

                            $removeBackslash = function ($value) {
                                return ltrim($value, "\\");
                            };

                            $removeSlashes = function ($value) {
                                return ltrim($value, "//");
                            };

                            $result = array_map($removeBackslash, $nameServerValues);
                        }
                        */

                        $customVar = "\\";
                        foreach($nameServerValues as $value){
                            if (strpos($value, $customVar) !== false) {
                                $element = str_replace($customVar, "", $value);
                                array_push($nameServerCleanedValues,$value);
                            }else{
                                array_push($nameServerCleanedValues,$value);
                            }
                        }

                        $customIrs = null;
                        if(count($nameServerCleanedValues) == 0){
                            $nameServerValues = $customIrs;

                            $nameServerCleanedValues = str_replace("\\", "", $nameServerValues);
                        }

                    } else {
                        Session::flash('nons', 'اطلاعات فضای نام دامنه برای دامنه مورد نظر یافت نشد');
                    }
                }

                // $recordsMX = $dns->getRecords($domain, DNS_MX);
                $recordsAll  = $dns->getRecords($domain, DNS_A | DNS_AAAA);

                $ipDomain    = $recordsAll[0]->ip();
                $hostDomain  = $recordsAll[0]->host();
                $typeDomain  = $recordsAll[0]->type();
                $ttlDomain   = $recordsAll[0]->ttl();
                $classDomain = $recordsAll[0]->class();

                $responseData = [
                    'nameServerCleanedValues' => $nameServerCleanedValues,
                    'clientIp' => $clientIp,
                    'ipDomain' => $ipDomain,
                    'hostDomain' => $hostDomain,
                    'typeDomain' => $typeDomain,
                    'ttlDomain' => $ttlDomain,
                    'classDomain' => $classDomain,
                ];
            }

            return response()->json([
                'message' => 'success',
                'data' => $responseData,
            ]);
        }else{
            
            return response()->json([
                'message' => 'url segment is missing'
            ]);
        }
    }

    public function getWhois($domain)
    {
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];
        $options = [
            'form_params' => [
                'action' => 'DomainWhois',
                'username' => 'TtQn7czD2AIC0b8Cfb0UrV8abdBTiWMq',
                'password' => 'SvvABqqRhFver5ZGeSwQ5FQ15cUQmWZW',
                'domain' => $domain,
                'responsetype' => 'json'
            ]
        ];

        $response = $client->post('https://host.asrepayesh.com/includes/api.php', [
            'headers' => $headers,
            'form_params' => $options['form_params']
        ]);

        $body = $response->getBody()->getContents();

        return $body;
    }
}