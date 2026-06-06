@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <div class="section-kicker">
                    // INTEGRACIONES
                </div>

                <h1 class="page-title">
                    Carriers
                </h1>

                <p class="text-muted">
                    Administración de carriers e integraciones API.
                </p>

            </div>

            <a
                href="{{ route('admin.carriers.create') }}"
                class="btn btn-success"
            >
                + Nuevo Carrier
            </a>

        </div>

        <div class="quote-box">

            <table class="table">

                <thead>
                <tr>
                    <th>Carrier</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>

                <tbody>

                @foreach($carriers as $carrier)

                    <tr>

                        <td>
                            {{ $carrier->name }}
                        </td>

                        <td>
                            {{ $carrier->carrier_type }}
                        </td>

                        <td>
                            {{ $carrier->status }}
                        </td>

                        <td>

                            <a
                                href="{{ route('admin.carriers.edit',$carrier) }}"
                                class="btn btn-primary btn-sm"
                            >
                                Editar
                            </a>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endsection
