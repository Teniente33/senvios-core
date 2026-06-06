@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        ```
        <div class="mb-4">

            <div class="section-kicker">
                // INTEGRACIONES
            </div>

            <h1 class="page-title">
                Nuevo Carrier
            </h1>

            <p class="text-muted">
                Registrar carrier, cuenta y credenciales API.
            </p>

        </div>

        <form
            action="{{ route('admin.carriers.store') }}"
            method="POST"
        >

            @csrf

            <div class="row">

                <div class="col-md-6">

                    <div class="quote-box mb-4">

                        <h4>Carrier</h4>

                        <hr>

                        <div class="mb-3">

                            <label class="form-label">
                                Nombre
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Slug
                            </label>

                            <input
                                type="text"
                                name="slug"
                                class="form-control"
                                placeholder="zr"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tipo
                            </label>

                            <select
                                name="carrier_type"
                                class="form-control"
                            >
                                <option value="courier">Courier</option>
                                <option value="cargo">Cargo</option>
                                <option value="airline">Airline</option>
                                <option value="local">Local</option>
                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Estado
                            </label>

                            <select
                                name="status"
                                class="form-control"
                            >
                                <option value="active">
                                    Activo
                                </option>

                                <option value="inactive">
                                    Inactivo
                                </option>
                            </select>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="quote-box">

                        <h4>Cuenta Carrier</h4>

                        <hr>

                        <div class="mb-3">

                            <label class="form-label">
                                Alias
                            </label>

                            <input
                                type="text"
                                name="account_alias"
                                class="form-control"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Número Cuenta
                            </label>

                            <input
                                type="text"
                                name="account_number"
                                class="form-control"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Ambiente
                            </label>

                            <select
                                name="environment"
                                class="form-control"
                            >
                                <option value="sandbox">
                                    Sandbox
                                </option>

                                <option value="production">
                                    Producción
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>

            <div class="quote-box mt-4">

                <h4>
                    Credenciales API
                </h4>

                <hr>

                <div class="row">

                    <div class="col-md-6">

                        <label>
                            API URL
                        </label>

                        <input
                            type="text"
                            name="api_url"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-6">

                        <label>
                            API Token
                        </label>

                        <input
                            type="text"
                            name="api_token"
                            class="form-control"
                        >

                    </div>

                </div>

                <div class="row mt-3">

                    <div class="col-md-6">

                        <label>
                            Client ID
                        </label>

                        <input
                            type="text"
                            name="client_id"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-6">

                        <label>
                            Client Secret
                        </label>

                        <input
                            type="text"
                            name="client_secret"
                            class="form-control"
                        >

                    </div>

                </div>

            </div>

            <div class="mt-4">

                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Guardar Carrier
                </button>

            </div>

        </form>
        ```

    </div>

@endsection
