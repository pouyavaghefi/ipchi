<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GeoIp2\Database\Reader;
use App\Models\ClientIp;
use App\Http\Controllers\IPCHIController;

class ClientController extends IPCHIController
{
    public $baseUrl;
    public $clientIp;

    public function __construct()
    {
        $this->baseUrl = env('APP_URL');
        $this->clientIp = $_SERVER['REMOTE_ADDR'];
    }

    public function index(Request $request)
    {
        $baseUrl = $this->baseUrl;
        $clientIp = $this->clientIp;
       
        $isCLI = (php_sapi_name() == 'cli');
        $isTerminal = (isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/^(curl|wget)/i', $_SERVER['HTTP_USER_AGENT']) ? true : false);

        if($isCLI || $isTerminal){
            $output = [
                'ip' => $clientIp,
            ];
            echo json_encode($output);
        }else{
            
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

            if ($isCLI || $isTerminal) {
                $output = [
                    'ip' => $clientIp,
                    'country' => $countryName,
                    'continent' => $continentName
                ];
                echo json_encode($output);
            } else {
                $countryImage = 'unknown.png';
                $filePath = public_path('includes/css/img/flags/' . strtolower($countryCode) . '.png');

                if (file_exists($filePath)) {
                    $countryImage = asset('includes/css/img/flags/' . strtolower($countryCode) . '.png');
                }
            }

            if($continentName == "Asia"){
                $continentNameFa = "آسیا";
            }elseif($continentName == "Europe"){
                $continentNameFa = "اروپا";
            }else{
                $continentNameFa = "unknown";
            }

            return view('client.index', compact('baseUrl', 'clientIp', 'countryName','countryImage','continentName','countryCode','continentNameFa','autonomousSystemOrganization','network','prefix','latitude','longitude','time_zone'));
        }
    }
}
