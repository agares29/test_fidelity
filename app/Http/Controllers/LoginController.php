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
        try {
            $data = $request->only(['email', 'password']);

            $session = $this->synchroAndLogin();
            $customerList = $this->searchCustomer($session, $data);
            $synchro = $this->synchro();
            $customer = $this->makeLogin($synchro, $customerList, $data);

            // return response()->json(['status' => 'success'], 200);
            return redirect()->route('rewards-catalog.index');
        } catch (\Exception $e) {
            // return response()->json(['status' => 'error', 'error' => $e->getMessage()], 401);
            return redirect()->back()->withErrors(['login_error' => $e->getMessage()]);
        }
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

        if ($response->answerCode != 0) {
            throw new \Exception('Ups! Hay un error con las claves de synchroAndLogin');
        }

        return $response;
    }

    public function searchCustomer($session, $data)
    {
        $client = new SoapClient(env('TESTFIDELY_GENERAL_URL'));

        session(['sessionID2' => $session->sessionID]);

        $array = [
            'sessionID'      => $session->sessionID,
            'name'           => '',
            'surname'        => '',
            'birthdate'      => '',
            'birthdateDay'   => '',
            'birthdateMonth' => '',
            'birthdateYear'  => '',
            'cellphone'      => '',
            'facebookId'     => '',
            'pagination'     => '',
            'email'          => $data['email'],
            'card'           => '',
            'identityCard'   => '',
        ];

        $response = $client->SearchCustomerByPersonalData($array);

        if ($response->answerCode != 0) {
            throw new \Exception('Ups! Se presento un error con SearchCustomerByPersonalData.');
        }

        if (!isset($response->customerList)) {
            throw new \Exception('Por favor verifica las claves de acceso.');
        }

        if ($response->customerList->status != 1 || !in_array($response->customerList->customer_area_status, [1, 4])) {
            throw new \Exception('La cuenta no se encuentra registrada en nuestro sistema.');
        }

        return $response;
    }

    public function synchro()
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'kind' => 3,
            'campaignId' => 2005,
        ];

        $response = $client->Synchro($array);

        if ($response->answerCode != 0) {
            throw new \Exception('Ups! Se presento un error con synchro.');
        }

        return $response;
    }

    public function makeLogin($synchro, $customer, $data)
    {
        $client = new SoapClient(env('TESTFIDELY_CUSTOMER_AREA_URL'));

        $array = [
            'session'              => $synchro->session,
            'username'             => $customer->customerList->personalInfo->userName,
            'password'             => $data['password'],
            'deviceType'           => '',
            'versionFW'            => '',
            'rememberMe'           => '',
            'calculateBillingData' => '',
            'playerID'             => '',
        ];

        $response = $client->Login($array);

        if ($response->answerCode != 0) {
            throw new \Exception('Por favor verifica las claves de acceso.');
        }

        session(['sessionID' => $synchro->session]);

        return $response;
    }
}
