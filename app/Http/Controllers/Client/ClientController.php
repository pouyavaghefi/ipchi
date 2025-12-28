<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GeoIp2\Database\Reader;
use App\Models\ClientIp;
use App\Http\Controllers\IPCHIController;
use GeoIp2\Exception\AddressNotFoundException;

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
        $isTerminal = (isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/^(curl|wget)/i', $_SERVER['HTTP_USER_AGENT']));

        if($isCLI || $isTerminal){
            $output = ['ip' => $clientIp];
            echo json_encode($output);
            return;
        }

        $countryName = $continentName = $countryCode = $autonomousSystemOrganization = $network = $prefix = $latitude = $longitude = $time_zone = null;

        try {
            $reader = new Reader(public_path('assets/maxdb/GeoLite2-Country.mmdb'));
            $reader2 = new Reader(public_path('assets/maxdb/GeoLite2-ASN.mmdb'));
            $reader3 = new Reader(public_path('assets/maxdb/GeoLite2-City.mmdb'));

            try {
                $record = $reader->Country($clientIp);
                $countryCode = $record->country->isoCode;
                $countryName = $record->country->name;
                $continentName = $record->continent->name;
            } catch (AddressNotFoundException $e) {
                $countryCode = 'unknown';
                $countryName = 'unknown';
                $continentName = 'unknown';
            }

            try {
                $record2 = $reader2->ASN($clientIp);
                $autonomousSystemOrganization = $record2->autonomousSystemOrganization;
                $network = $record2->network;
                $prefix = $record2->raw['prefix_len'];
            } catch (AddressNotFoundException $e) {
                $autonomousSystemOrganization = $network = $prefix = null;
            }

            try {
                $record3 = $reader3->City($clientIp);
                $latitude = $record3->location->latitude;
                $longitude = $record3->location->longitude;
                $time_zone = $record3->location->time_zone ?? null;
            } catch (AddressNotFoundException $e) {
                $latitude = $longitude = $time_zone = null;
            }

        } catch (\Exception $e) {
            // log other errors
            \Log::error($e->getMessage());
        }

        $countryImage = 'unknown.png';
        $filePath = public_path('includes/css/img/flags/' . strtolower($countryCode) . '.png');
        if (file_exists($filePath)) {
            $countryImage = asset('includes/css/img/flags/' . strtolower($countryCode) . '.png');
        }

        $continentNameFa = match($continentName) {
            'Asia' => 'آسیا',
            'Europe' => 'اروپا',
            default => 'unknown'
        };

        return view('client.index', compact(
            'baseUrl', 'clientIp', 'countryName','countryImage',
            'continentName','countryCode','continentNameFa',
            'autonomousSystemOrganization','network','prefix',
            'latitude','longitude','time_zone'
        ));
    }
}
