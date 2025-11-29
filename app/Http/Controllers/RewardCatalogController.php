<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use SoapClient;

class RewardCatalogController extends Controller
{
    public function index(Request $request)
    {
        try {
            $response = $this->getPrizesByCustomer($request);

            return Inertia::render('RewardsCatalog', [
                'prizeList' => $response->prizeList,
            ]);
        } catch (Exception $e) {
            return redirect()->route('show-login-form')->withErrors(['login_error' => $e->getMessage()]);
        }
    }

    public function getPrizesByCustomer(Request $request)
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'sessionID'              => session('sessionID'),
            'catalogId'              => '',
            'prizeID'                => '',
            'categoryId'             => '',
            // 'prizeEnabled'           => '',
            'prizeCode'              => '',
            'useBalanceCustomer'     => '',
            'onlyOutstandingPrize'   => '',
            'filterKind'             => '',
            'lastDays'               => '',
            'prizesCount'            => '',
            'onlyForGift'            => '',
            'showOnlyPrizeNotExceed' => '',
            'pagination'             => [
                'InitLimit' => 0,
                'rowCount'  => 100,
                'orders'    => [
                    [
                        'columnName' => '',
                        'criterial'  => '',
                    ]
                ],
            ]
        ];

        $response = $client->GetPrizesByCustomer($array);

        if ($response->answerCode != 0) {
            $request->session()->flush();
            throw new Exception('Su sesión ha terminado');
        }

        return $response;
    }
}
