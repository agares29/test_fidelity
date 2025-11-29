<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use SoapClient;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $this->checkLogged();
        return Inertia::render('Login');
    }

    public function checkLogged()
    {
        if (session()->has('sessionID')) {
            return redirect()->route('rewards-catalog.index')->send();
        }
    }

    public function login(Request $request)
    {
        try {
            $data = $request->only(['email', 'password']);

            $session = $this->synchroAndLogin();
            $customerList = $this->searchCustomer($session, $data);
            $synchro = $this->synchro();
            $customer = $this->makeLogin($synchro, $customerList, $data);

            return redirect()->route('rewards-catalog.index');
        } catch (Exception $e) {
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
            throw new Exception('Error claves synchroAndLogin.');
        }

        return $response;
    }

    public function searchCustomer($session, $data)
    {
        $client = new SoapClient(env('TESTFIDELY_GENERAL_URL'));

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
            throw new Exception('Error SearchCustomerByPersonalData.');
        }

        if (!isset($response->customerList)) {
            throw new Exception('Correo electrónico incorrecto.');
        }

        if ($response->customerList->status != 1 || !in_array($response->customerList->customer_area_status, [1, 4])) {
            throw new Exception('Cuenta no registrada.');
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
            throw new Exception('Error con Synchro.');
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
            throw new Exception('Contraseña incorrecta.');
        }

        session(['sessionID' => $synchro->session]);
        session(['category' => $response->customer->category]);

        return $response;
    }

    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect()->route('show-login-form');
    }
}
