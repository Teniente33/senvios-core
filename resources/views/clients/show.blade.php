<x-app-layout>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/modules/clients.css') }}">
    @endpush

    <div class="clients-shell">
        <div class="client-profile-hero">
            <div>
                <div class="clients-kicker">FICHA MAESTRA LOGÍSTICA Y FISCAL</div>
                <h1>{{ $client->legal_name }}</h1>
                <p>{{ $client->type_label }} · RFC: {{ $client->tax_id ?: 'Pendiente' }}</p>
            </div>

            <div class="client-profile-actions">
                <span class="client-status client-status-{{ $client->status }}">
                    {{ $client->status_label }}
                </span>

                <a href="{{ route('clients.index') }}" class="senvios-btn-secondary">Volver</a>
            </div>
        </div>

        @if(session('success'))
            <div class="senvios-alert-success">{{ session('success') }}</div>
        @endif

        <div class="clients-kpi-grid">
            <div class="clients-kpi-card">
                <span>Direcciones</span>
                <strong>{{ $summary['addresses'] }}</strong>
            </div>

            <div class="clients-kpi-card">
                <span>Contactos</span>
                <strong>{{ $summary['contacts'] }}</strong>
            </div>

            <div class="clients-kpi-card">
                <span>Documentos</span>
                <strong>{{ $summary['documents'] }}</strong>
            </div>

            <div class="clients-kpi-card">
                <span>Envíos</span>
                <strong>{{ $summary['shipments'] }}</strong>
            </div>

            <div class="clients-kpi-card">
                <span>Wallet</span>
                <strong class="small-kpi">{{ $summary['wallet'] }}</strong>
            </div>
        </div>

        <div class="client-profile-tabs">
            <a href="#info">Información</a>
            <a href="#fiscal">Fiscal CFDI 4.0</a>
            <a href="#addresses">Direcciones</a>
            <a href="#contacts">Contactos</a>
            <a href="#documents">Documentos</a>
            <a href="#shipments">Envíos</a>
            <a href="#quotes">Cotizaciones</a>
        </div>

        <section id="info" class="client-profile-card">
            <h2>Información general</h2>

            <div class="client-info-grid">
                <div>
                    <span>Tipo</span>
                    <strong>{{ $client->type_label }}</strong>
                </div>

                <div>
                    <span>Nombre / Razón social</span>
                    <strong>{{ $client->legal_name }}</strong>
                </div>

                <div>
                    <span>RFC</span>
                    <strong>{{ $client->tax_id ?: 'Pendiente' }}</strong>
                </div>

                <div>
                    <span>Email</span>
                    <strong>{{ $client->email ?: 'Sin email' }}</strong>
                </div>

                <div>
                    <span>Teléfono</span>
                    <strong>{{ $client->phone ?: 'Sin teléfono' }}</strong>
                </div>

                <div>
                    <span>Fecha alta</span>
                    <strong>{{ optional($client->created_at)->format('d/m/Y') }}</strong>
                </div>
            </div>
        </section>

        <section id="fiscal" class="client-profile-card">
            <h2>Fiscal CFDI 4.0</h2>

            <div class="client-warning-box">
                <strong>Preparado para CFDI 4.0</strong>
                <p>
                    Tu tabla clients todavía no contiene régimen fiscal, uso CFDI, método de pago, forma de pago ni email de facturación.
                    Esta pestaña queda lista visualmente para la siguiente migración fiscal.
                </p>
            </div>

            <div class="client-info-grid">
                <div>
                    <span>RFC receptor</span>
                    <strong>{{ $client->tax_id ?: 'Pendiente' }}</strong>
                </div>

                <div>
                    <span>Razón social receptor</span>
                    <strong>{{ $client->legal_name }}</strong>
                </div>

                <div>
                    <span>Régimen fiscal</span>
                    <strong>Pendiente</strong>
                </div>

                <div>
                    <span>Uso CFDI</span>
                    <strong>Pendiente</strong>
                </div>

                <div>
                    <span>Email facturación</span>
                    <strong>{{ $client->email ?: 'Pendiente' }}</strong>
                </div>

                <div>
                    <span>Domicilio fiscal</span>
                    <strong>{{ $client->addresses->first()?->street ?? 'Pendiente' }}</strong>
                </div>
            </div>
        </section>

        <section id="addresses" class="client-profile-card">
            <h2>Direcciones</h2>

            <div class="client-address-grid">
                @forelse($client->addresses as $address)
                    <div class="client-address-card">
                        <div class="client-address-top">
                            <strong>{{ $address->pivot->label ?: 'Dirección' }}</strong>

                            @if($address->pivot->is_default)
                                <span>Predeterminada</span>
                            @endif
                        </div>

                        <p>
                            {{ $address->street }}
                            {{ $address->external_number }}
                            {{ $address->internal_number ? 'Int. '.$address->internal_number : '' }}
                        </p>

                        <small>
                            País ID {{ $address->country_id }},
                            Estado ID {{ $address->state_id }},
                            Municipio ID {{ $address->municipality_id }},
                            CP ID {{ $address->postal_code_id }}
                        </small>

                        @if($address->references)
                            <em>{{ $address->references }}</em>
                        @endif
                    </div>
                @empty
                    <p>Sin direcciones registradas.</p>
                @endforelse
            </div>
        </section>

        <section id="contacts" class="client-profile-card">
            <h2>Contactos</h2>

            <div class="client-contact-grid">
                @forelse($client->contacts as $contact)
                    <div class="client-contact-card">
                        <strong>{{ $contact->name }}</strong>
                        <span>{{ $contact->position ?: 'Contacto' }}</span>
                        <p>{{ $contact->email ?: 'Sin email' }}</p>
                        <p>{{ $contact->phone ?: 'Sin teléfono' }}</p>
                    </div>
                @empty
                    <p>Sin contactos registrados.</p>
                @endforelse
            </div>
        </section>

        <section id="documents" class="client-profile-card">
            <h2>Documentos</h2>

            <div class="client-placeholder">
                <strong>Documentos próximamente</strong>
                <p>Constancia fiscal, INE, acta constitutiva, poder notarial, comprobante de domicilio y contratos.</p>
            </div>
        </section>

        <section id="shipments" class="client-profile-card">
            <h2>Historial de envíos</h2>

            <div class="client-placeholder">
                <strong>Envíos próximamente</strong>
                <p>Se mostrarán las guías generadas por este cliente, estatus, carrier, origen, destino y costo.</p>
            </div>
        </section>

        <section id="quotes" class="client-profile-card">
            <h2>Historial de cotizaciones</h2>

            <div class="client-placeholder">
                <strong>Cotizaciones próximamente</strong>
                <p>Se mostrarán cotizaciones realizadas, carriers ofertados, tarifa seleccionada y conversión a envío.</p>
            </div>
        </section>
    </div>
</x-app-layout>
