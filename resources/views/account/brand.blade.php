@extends('layouts.app')
@section('content')
<div class="wallet-page acct-page" style="max-width:820px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Mi marca</h1>
            <p class="ph-sub">Agrega los elementos de tu marca y personaliza la experiencia de tus clientes.</p>
        </div>
    </div>

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif

    <form method="POST" action="{{ route('brand.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="card" style="margin-bottom:16px;">
            <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-palette" style="color:#7c3aed;margin-right:8px;"></i>Personalización</h2>
            <label>Nombre de tu empresa</label>
            <input type="text" name="company_name" value="{{ old('company_name',$brand- @if($errors->has('company_name')) aria-invalid="true" aria-describedby="company_name-error" @endif>company_name) }}">
            <label style="margin-top:10px;display:block;">Color</label>
            <input type="text" name="color" value="{{ old('color',$brand- @if($errors->has('color')) aria-invalid="true" aria-describedby="color-error" @endif>color) }}" placeholder="#D68205">
            <div class="cm-grid-2" style="margin-top:10px;">
                <div><label>Logotipo</label><input type="file" name="logo" accept=".jpg,.png" @if($errors->has('logo')) aria-invalid="true" aria-describedby="logo-error" @endif></div>
                <div><label>Favicon</label><input type="file" name="favicon" accept=".ico,.png" @if($errors->has('favicon')) aria-invalid="true" aria-describedby="favicon-error" @endif></div>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-address-card" style="color:#2563eb;margin-right:8px;"></i>Información de contacto</h2>
            <label style="margin-top:10px;display:block;">Dirección comercial</label>
            <textarea name="address" rows="2" style="width:100%;border-radius:10px;border:1px solid #e2e8f0;padding:10px;" placeholder="Calle, número, colonia, C.P., ciudad, estado">{{ old('address', $brand->address) }}</textarea>
            <small style="display:block;color:#64748b;margin-bottom:10px;">Se muestra en el ticket de venta.</small>
            <label>Email de tu empresa</label>
            <input type="email" name="contact_email" value="{{ old('contact_email',$brand- @if($errors->has('contact_email')) aria-invalid="true" aria-describedby="contact_email-error" @endif>contact_email) }}">
            <label style="margin-top:10px;display:block;">Celular</label>
            <input type="text" name="phone" value="{{ old('phone',$brand- @if($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>phone) }}">
            <label style="margin-top:10px;display:block;">URL de tu empresa</label>
            <input type="url" name="website" value="{{ old('website',$brand- @if($errors->has('website')) aria-invalid="true" aria-describedby="website-error" @endif>website) }}">
        </div>

        <div class="card" style="margin-bottom:16px;">
            <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-share-nodes" style="color:#059669;margin-right:8px;"></i>Redes sociales</h2>
            @php $s = $brand->socials ?? []; @endphp
            <label>WhatsApp</label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp',$s['whatsapp'] ?? '') }}" @if($errors->has('whatsapp')) aria-invalid="true" aria-describedby="whatsapp-error" @endif>
            <label style="margin-top:10px;display:block;">TikTok</label>
            <input type="url" name="tiktok" value="{{ old('tiktok',$s['tiktok'] ?? '') }}" @if($errors->has('tiktok')) aria-invalid="true" aria-describedby="tiktok-error" @endif>
            <label style="margin-top:10px;display:block;">Instagram</label>
            <input type="url" name="instagram" value="{{ old('instagram',$s['instagram'] ?? '') }}" @if($errors->has('instagram')) aria-invalid="true" aria-describedby="instagram-error" @endif>
            <label style="margin-top:10px;display:block;">Facebook</label>
            <input type="url" name="facebook" value="{{ old('facebook',$s['facebook'] ?? '') }}" @if($errors->has('facebook')) aria-invalid="true" aria-describedby="facebook-error" @endif>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-globe" style="color:#d97706;margin-right:8px;"></i>Configuración de página de rastreo</h2>
            <label>Banner</label>
            <input type="file" name="banner" accept=".jpg,.png" @if($errors->has('banner')) aria-invalid="true" aria-describedby="banner-error" @endif>
            <label style="margin-top:10px;display:block;">Enlace del banner</label>
            <input type="url" name="banner_url" value="{{ old('banner_url',$brand- @if($errors->has('banner_url')) aria-invalid="true" aria-describedby="banner_url-error" @endif>banner_url) }}">
            <label style="margin-top:10px;display:block;">CSS personalizado</label>
            <textarea name="custom_css" rows="6" style="width:100%;border-radius:10px;border:1px solid #e2e8f0;padding:10px;">{{ old('custom_css',$brand->custom_css) }}</textarea>
        </div>

        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="{{ route('brand.index') }}" class="btn-light">Cancelar</a>
        </div>
    </form>
</div>
@endsection
@include('wallet.partials.styles')