<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use SoapClient;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return Inertia::render('Login');
    }

    public function login(Request $request)
    {
        $data = $request->only(['email', 'password']);

        $response = $this->synchroAndLogin();
        $customerList = $this->searchCustomer($response, $data);
        $synchro = $this->synchro();
        $customer = $this->makeLogin($synchro, $customerList, $data);

        return redirect()->route('rewards-catalog.index');
    }

    public function synchroAndLogin()
    {
        $client = new SoapClient(env('TESTFIDELY_GENERAL_URL'));

        $array = [
            'serialNumber' => env('TESTFIDELY_SERIAL_NUMBER'),
            'username'     => env('TESTFIDELY_USERNAME'),
            'password'     => env('TESTFIDELY_PASSWORD'),
            'foreignID'    => 0,
        ];

        $response = $client->SynchroAndLogin($array);

        return $response;
    }

    public function searchCustomer($response, $data)
    {
        $client = new SoapClient(env('TESTFIDELY_GENERAL_URL'));

        $array = [
            'sessionID'      => $response->sessionID,
            'name'           => '',
            'surname'        => '',
            'birthdate'      => '',
            'birthdateDay'   => '',
            'birthdateMonth' => '',
            'birthdateYear'  => '',
            'cellphone'      => '',
            'facebookId'     => '',
            'pagination'     => 0,
            'email'          => $data['email'],
        ];

        $response = $client->SearchCustomerByPersonalData($array);

        return $response;

        /*
        {#281 ▼ // app\Http\Controllers\LoginController.php:62
            +"answerCode": 0
            +"customerList": {#282 ▼
                +"id": 1873739
                +"campaignId": 2005
                +"card": 30000000000071
                +"status": 1
                +"fidelyCode": 0
                +"parentCustomerId": 0
                +"mlmCustomerId": 0
                +"personalInfo": {#280 ▶}
            }
            +"pagination": {#284 ▼
                +"initLimit": 0
                +"rowCount": 10
                +"recordsTotal": 1
                +"actualPage": 1
                +"totalPages": 1
            }
        }
        */
    }

    public function synchro()
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'kind' => 3,
            'campaignId' => 2005,
        ];

        $response = $client->Synchro($array);

        session(['sessionID' => $response->session]);

        // dd($response);

        return $response;

        /*
        {#286 ▼ // app\Http\Controllers\LoginController.php:102
            +"answerCode": 0
            +"session": "371cb9bd-2af8-4a80-9031-7eacd2169f28"
        }
        */
    }

    public function makeLogin($synchro, $customer, $data)
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'session' => $synchro->session,
            'username' => $customer->customerList->personalInfo->userName,
            'password' => $data['password'],
            'deviceType' => '',
            'versionFW' => '',
            'rememberMe' => '',
            'calculateBillingData' => '',
            'playerID' => '',
        ];

        $response = $client->Login($array);

        //dd($response);

        return $response;

        /*
        {#285 ▼ // app\Http\Controllers\LoginController.php:132
            +"answerCode": 0
            +"customer": {#288 ▼
                +"id": 1873739
                +"campaign": 2005
                +"card": "30000000000071"
                +"fidelyCode": 0
                +"identityCard": "55171499"
                +"category": 3230
                +"status": 1
                +"name": "*"
                +"surname": "*"
                +"gender": "N"
                +"userName": "30000000000071"
                +"pincode": "9013"
                +"expiration": "2026-11-24T22:48:29.000-03:00"
                +"flags": {#287 ▶}
                +"privacy": {#289 ▶}
                +"cardType": 0
                +"languageId": 3
                +"pointsCharged": 0.001
                +"pointsChargedCount": 1
                +"pointsUsed": 0.0
                +"pointsUsedCount": 0
                +"pointsStatusCharged": 0.0
                +"pointsStatusUsed": 0.0
                +"pointsMLMCharged": 0.0
                +"pointsMLMUsed": 0.0
                +"creditsCharged": 0.0
                +"creditsUsed": 0.0
                +"creditsGiftCharged": 0.0
                +"creditsGiftUsed": 0.0
                +"rechargesCard": 1
                +"usesCard": 0
                +"lastMovement": "2025-11-24T19:48:29.518-03:00"
                +"mailContactData": "gerardo.lopez@correo.com"
                +"mobileContactData": "5510000006"
                +"parentCustomerId": 0
                +"percentajePointsParentCustomer": 0.0
                +"percentajeCreditsParentCustomer": 0.0
                +"mlmCustomerId": null
                +"geo_lat": 0.0
                +"geo_long": 0.0
                +"country": 4
                +"geoLevel1": 0
                +"geoLevel2": 0
                +"geoLevel3": 0
                +"geoLevel4": 0
                +"geoLevel5": 0
                +"balance_points": 0.001
                +"balance_credits": 0.0
                +"balance_gift_credits": 0.0
                +"balance_status_points": 0.0
                +"expiredPoints": 0.0
                +"zoneId": 965
                +"customer_area_status": 1
                +"totalExchangedPrizes": 0
                +"totalMoneyInSale": 0.0
                +"paidMoneyInSale": 0.0
                +"totalMlmChildren": 0
                +"totalManualDischargedPoints": 0.0
                +"totalDischargedPointsInSale": 0.0
                +"totalDischargedPointsInExchanged": 0.0
                +"totalDischargedPointsInTransfer": 0.0
                +"registration_shop_id": 0
                +"registration_net_id": 0
                +"registration_shop_foreign_id": 0
                +"registration_net_foreign_id": 0
                +"activationDate": "2025-11-24T19:49:21.399-03:00"
                +"invitor_code": "0P4JHS"
                +"customerInformationToExpired": {#290 ▶}
                +"pointStatus": 0.0
                +"lastModify": "2025-11-24T19:48:29.559-03:00"
                +"activationACDate": "2025-11-24T19:49:22.085-03:00"
            }
            +"campaign": {#291 ▼
                +"id": 2005
                +"code": 392
                +"name": "Exclusive +"
                +"amountLastMovements": 10
                +"pointsTag": "Puntos"
                +"creditsTag": "Créditos"
                +"amountPrizes": 0
                +"amountDayNewsPrizes": 30
                +"rights": {#292 ▶}
                +"operativeFlagsDTO": {#293 ▼
                +"flags": 34047224
                +"useNameAsLoginInCustomersArea": false
                +"useCardAsLoginInCustomersArea": true
                +"useMailAsLoginInCustomersArea": false
                +"useIdentityCardAsLoginInCustomersArea": false
                +"useCustomerSearchByDNI": true
                +"useCustomerSearchByCard": true
                +"useCustomerSearchByBirthdate": true
                +"useCustomerSearchByCustomerID": true
                +"usePartialDeliverPrizes": true
                +"useCentralizedIssueCards": false
                +"useCustomerIDAsLoginInCustomersArea": false
                +"showMinimumInfoinCustomerSearch": false
                +"askTicketInfoInSale": true
                +"askBirthdateInReplaceCard": false
                +"askDNIInReplaceCard": false
                +"showNetMovements": true
                +"useManualAmountInsteadProducts": false
                +"useMultipleExchange": true
                }
            }
            +"token": ""
        }
        */
    }
}
