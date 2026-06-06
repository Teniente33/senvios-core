<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Carrier;
use App\Models\CarrierAccount;
use App\Models\CarrierCredential;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
class CarrierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carriers = Carrier::with([
            'accounts.credentials'
        ])->get();

        return view(
            'admin.carriers.index',
            compact('carriers')
        );

        $carriers = Carrier::with('accounts')->get();

        return view(
            'admin.carriers.index',
            compact('carriers')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.carriers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $carrier = Carrier::create([

                'name'         => $request->name,
                'slug'         => $request->slug,
                'carrier_type' => $request->carrier_type,
                'status'       => $request->status,

            ]);

            $account = CarrierAccount::create([

                'company_id'     => 1,
                'carrier_id'     => $carrier->id,
                'alias'          => $request->account_alias,
                'account_number' => $request->account_number,
                'environment'    => $request->environment,
                'status'         => 'active',

            ]);

            $credentials = [

                'api_url'       => $request->api_url,
                'api_token'     => $request->api_token,
                'client_id'     => $request->client_id,
                'client_secret' => $request->client_secret,

            ];

            foreach ($credentials as $key => $value) {

                if (empty($value)) {
                    continue;
                }

                CarrierCredential::create([

                    'carrier_account_id' => $account->id,

                    'key_name' => $key,

                    'encrypted_value' => Crypt::encryptString(
                        $value
                    ),

                ]);
            }
        });

        return redirect()
            ->route('admin.carriers.index')
            ->with(
                'success',
                'Carrier creado correctamente'
            );
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
