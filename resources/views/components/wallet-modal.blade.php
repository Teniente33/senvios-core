<div id="rechargesModal" class="recharges-modal">

    <div class="recharges-modal-content">

        <!-- HEADER -->

        <div class="recharges-modal-header">

            <div>
                <h2>Agregar créditos</h2>

                <p>
                    Recarga saldo en tu recharges utilizando alguno de los métodos disponibles.
                </p>
            </div>

            <button
                class="close-btn"
                onclick="closerechargesModal()"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <!-- MÉTODOS -->

        <div id="rechargesMethods">

            <div class="recharges-method-grid">

                <button
                    class="recharges-method-card"
                    onclick="showSpeiSection()"
                >
                    <i class="fa-solid fa-building-columns"></i>

                    <span>SPEI</span>

                    <small>Transferencia bancaria</small>
                </button>

                <button class="recharges-method-card">
                    <i class="fa-brands fa-paypal"></i>

                    <span>PayPal</span>

                    <small>Pago inmediato</small>
                </button>

                <button class="recharges-method-card">
                    <i class="fa-solid fa-credit-card"></i>

                    <span>Mercado Pago</span>

                    <small>Tarjeta o saldo</small>
                </button>

                <button class="recharges-method-card">
                    <i class="fa-solid fa-store"></i>

                    <span>OXXO Pay</span>

                    <small>Pago en efectivo</small>
                </button>

                <button class="recharges-method-card">
                    <i class="fa-solid fa-recharges"></i>

                    <span>OpenPay</span>

                    <small>Tarjeta y SPEI</small>
                </button>

                <button class="recharges-method-card">
                    <i class="fa-solid fa-money-check-dollar"></i>

                    <span>Conekta</span>

                    <small>Pasarela de pago</small>
                </button>

            </div>

        </div>

        <!-- SPEI -->

        <div
            id="speiSection"
            style="display:none;"
        >

            <div class="recharges-alert">

                <i class="fa-solid fa-circle-info"></i>

                <div>

                    <strong>Transferencia SPEI sin comisión</strong>

                    <p>
                        Los créditos se reflejarán después de validar la transferencia.
                    </p>

                </div>

            </div>

            <div class="recharges-highlight">

                <span>
                    CLABE Interbancaria
                </span>

                <h3>
                    646180600400233902
                </h3>

                <button
                    type="button"
                    onclick="copyText('646180600400233902')"
                >
                    <i class="fa-regular fa-copy"></i>
                </button>

            </div>

            <div class="recharges-bank-card">

                <div class="recharges-bank-row">
                    <label>Banco</label>
                    <strong>STP</strong>
                </div>

                <div class="recharges-bank-row">
                    <label>Beneficiario</label>
                    <strong>SENVIOS SAAS</strong>
                </div>

                <div class="recharges-bank-row">
                    <label>RFC</label>
                    <strong>XXX010101XXX</strong>
                </div>

                <div class="recharges-bank-row">
                    <label>Referencia</label>
                    <strong>USR-000001</strong>
                </div>

            </div>

            <div class="recharges-upload">

                <label>
                    Comprobante de pago
                </label>

                <input
                    type="file"
                    class="form-control"
                >

            </div>

            <div class="recharges-actions">

                <button
                    class="btn-secondary"
                    onclick="showrechargesMethods()"
                >
                    Regresar
                </button>

                <button
                    class="btn-primary"
                    onclick="copyBankData()"
                >
                    Copiar datos bancarios
                </button>

            </div>

        </div>

    </div>

</div>

<script>
    function showSpeiSection()
    {
    document.getElementById('rechargesMethods').style.display = 'none';
    document.getElementById('speiSection').style.display = 'block';
    }

    function showrechargesMethods()
    {
    document.getElementById('rechargesMethods').style.display = 'block';
    document.getElementById('speiSection').style.display = 'none';
    }

    function copyText(text)
    {
    navigator.clipboard.writeText(text);
    }

    function copyBankData()
    {
    navigator.clipboard.writeText(`
    Banco: STP
    CLABE: 646180600400233902
    Beneficiario: SENVIOS SAAS
    RFC: XXX010101XXX
    Referencia: USR-000001
    `);

    alert('Datos bancarios copiados');
    }
</script>
