<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de equipos</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        h1 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .meta {
            font-size: 11px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #777;
            padding: 4px;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-right {
            text-align: right;
        }
        .small {
            font-size: 10px;
        }
    </style>
</head>
<body>
    <h1>Inventario de equipos</h1>

    <div class="meta">
        <div><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}</div>
        @if(!empty($filters['estado']))
            <div><strong>Estado:</strong> {{ $filters['estado'] }}</div>
        @endif
        @if(!empty($filters['department_id']))
            <div>
                <strong>Departamento:</strong>
                {{ optional($departments->firstWhere('id', $filters['department_id']))?->nombre }}
            </div>
        @endif
        @if(!empty($filters['q']))
            <div><strong>Búsqueda:</strong> "{{ $filters['q'] }}"</div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Tipo</th>
                <th>Marca / Modelo</th>
                <th>Departamento</th>
                <th>Estado</th>
                <th>Hostname</th>
                <th class="small">IP</th>
                <th class="small">MAC</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($assets as $asset)
                <tr>
                    <td>{{ $asset->codigo_inventario }}</td>
                    <td>{{ $asset->tipo }}</td>
                    <td>{{ trim($asset->marca.' '.$asset->modelo) }}</td>
                    <td>{{ $asset->department?->nombre }}</td>
                    <td>{{ $asset->estado }}</td>
                    <td>{{ $asset->hostname }}</td>
                    <td class="small">{{ $asset->ip }}</td>
                    <td class="small">{{ $asset->mac_address }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
