<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(20);

        return view(
            'clients.index',
            compact('clients')
        );
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $client = Client::create([

            'client_code' => 'CLI-'.time(),

            'person_type' => $request->person_type,

            'business_name' => $request->business_name,

            'first_name' => $request->first_name,

            'last_name' => $request->last_name,

            'rfc' => $request->rfc,

            'email' => $request->email,

            'phone' => $request->phone,

            'client_type' => $request->client_type,

            'status' => 'active',

        ]);

        return redirect()
            ->route(
                'clients.show',
                $client
            );
    }

    public function show(Client $client)
    {
        return view(
            'clients.show',
            compact('client')
        );
    }
}
