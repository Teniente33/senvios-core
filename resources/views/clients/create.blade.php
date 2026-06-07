<x-app-layout>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/modules/clients.css') }}">
    @endpush

    <div class="clients-shell">
        <div class="clients-header">
            <div>
                <div class="clients-kicker">ALTA DE CLIENTE</div>
                <h1>Nuevo cliente</h1>
                <p>Registra información comercial, fiscal, dirección principal y contacto operativo.</p>
            </div>

            <a href="{{ route('clients.index') }}" class="senvios-btn-secondary">
                Volver
            </a>
        </div>

        @if($errors->any())
            <div class="senvios-alert-error">
                <strong>Revisa la información:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('clients.store') }}" class="client-form-card">
            @csrf

            <section>
                <div class="form-section-title">
                    <span>01</span>
                    <div>
                        <h2>Información del cliente</h2>
                        <p>Datos base para operación en Senvios.</p>
                    </div>
                </div>

                <div class="client-form-grid">
                    <div>
                        <label>Tipo de cliente</label>
                        <select name="client_type" required>
                            <option value="individual" @selected(old('client_type') === 'individual')>Persona Física</option>
                            <option value="business" @selected(old('client_type') === 'business')>Persona Moral</option>
                        </select>
                    </div>

                    <div>
                        <label>Nombre completo / Razón social</label>
                        <input type="text" name="legal_name" value="{{ old('legal_name') }}" required>
                    </div>

                    <div>
                        <label>RFC</label>
                        <input type="text" name="tax_id" value="{{ old('tax_id') }}" placeholder="XAXX010101000">
                    </div>

                    <div>
                        <label>Email principal</label>
                        <input type="email" name="email" value="{{ old('email') }}">
                    </div>

                    <div>
                        <label>Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone') }}">
                    </div>
                </div>
            </section>

            <section>
                <div class="form-section-title">
                    <span>02</span>
                    <div>
                        <h2>Dirección fiscal / principal</h2>
                        <p>Se guarda en la tabla maestra addresses y se liga por client_addresses.</p>
                    </div>
                </div>

                <div class="client-form-grid">
                    <div>
                        <label>País ID</label>
                        <input type="number" name="country_id" value="{{ old('country_id', 1) }}" required>
                    </div>

                    <div>
                        <label>Estado ID</label>
                        <input type="number" name="state_id" value="{{ old('state_id', 1) }}" required>
                    </div>

                    <div>
                        <label>Municipio ID</label>
                        <input type="number" name="municipality_id" value="{{ old('municipality_id', 1) }}" required>
                    </div>

                    <div>
                        <label>Código Postal ID</label>
                        <input type="number" name="postal_code_id" value="{{ old('postal_code_id', 1) }}" required>
                    </div>

                    <div>
                        <label>Colonia ID</label>
                        <input type="number" name="neighborhood_id" value="{{ old('neighborhood_id') }}">
                    </div>

                    <div>
                        <label>Calle</label>
                        <input type="text" name="street" value="{{ old('street') }}" required>
                    </div>

                    <div>
                        <label>Número exterior</label>
                        <input type="text" name="external_number" value="{{ old('external_number') }}">
                    </div>

                    <div>
                        <label>Número interior</label>
                        <input type="text" name="internal_number" value="{{ old('internal_number') }}">
                    </div>

                    <div class="client-form-full">
                        <label>Referencias</label>
                        <input type="text" name="references" value="{{ old('references') }}" placeholder="Entre calles, edificio, acceso, horario, etc.">
                    </div>
                </div>
            </section>

            <section>
                <div class="form-section-title">
                    <span>03</span>
                    <div>
                        <h2>Contacto principal</h2>
                        <p>Contacto operativo para envíos, facturación o seguimiento.</p>
                    </div>
                </div>

                <div class="client-form-grid">
                    <div>
                        <label>Nombre</label>
                        <input type="text" name="contact_name" value="{{ old('contact_name') }}" required>
                    </div>

                    <div>
                        <label>Cargo / Área</label>
                        <input type="text" name="contact_position" value="{{ old('contact_position') }}" placeholder="Operaciones, facturación, logística">
                    </div>

                    <div>
                        <label>Email</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email') }}">
                    </div>

                    <div>
                        <label>Teléfono</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone') }}">
                    </div>
                </div>
            </section>

            <div class="client-form-actions">
                <a href="{{ route('clients.index') }}" class="senvios-btn-secondary">Cancelar</a>
                <button type="submit" class="senvios-btn-primary">Guardar cliente</button>
            </div>
        </form>
    </div>
</x-app-layout>
