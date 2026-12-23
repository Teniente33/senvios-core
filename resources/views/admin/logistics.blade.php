@extends('layouts.app')

@section('title', 'Logística por organización · Senvios')

@section('content')
    <div class="dash">
        <h1>Logística por organización</h1>
        <form method="POST" action="{{ route('admin.logistics.update') }}" style="margin: 16px 0;">
            @csrf
            <label>Organización
                <input type="text" name="organization" list="orgList" required maxlength="255">
            </label>
            <datalist id="orgList">
                @foreach ($organizations as $org)
                    <option value="{{ $org }}"></option>
                @endforeach
            </datalist>
            <label style="margin-left:12px;">
                <input type="checkbox" name="enabled" value="1"> Habilitar
            </label>
            <button type="submit" style="margin-left:12px;">Guardar</button>
        </form>

        <table class="recent-table">
            <thead><tr><th>Organización</th><th>Habilitada</th></tr></thead>
            <tbody>
                @foreach ($organizations as $org)
                    <tr>
                        <td>{{ $org }}</td>
                        <td>{{ ($enabled[$org] ?? false) ? 'Sí' : 'No' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection