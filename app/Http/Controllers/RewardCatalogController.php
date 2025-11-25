<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use SoapClient;

class RewardCatalogController extends Controller
{
    public function index()
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'sessionID' => session('sessionID'),
            'catalogId' => '',
            'prizeID' => '',
            'categoryId' => '',
            'prizeEnabled' => '',
            'prizeCode' => '',
            'useBalanceCustomer' => '',
            'pagination' => 1,
            'onlyOutstandingPrize' => '',
            'filterKind' => '',
            'lastDays' => '',
            'prizesCount' => 100,
            'onlyForGift' => '',
            'showOnlyPrizeNotExceed' => '',
        ];

        $response = $client->GetPrizesByCustomer($array);

        dd($response);

        return Inertia::render('RewardsCatalog');
    }
}
