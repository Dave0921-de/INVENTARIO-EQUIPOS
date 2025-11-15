<table>
    <thead>
        <tr>
            <th>Código inventario</th>
            <th>Tipo</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Departamento</th>
            <th>Estado</th>
            <th>Hostname</th>
            <th>IP</th>
            <th>MAC</th>
            <th>Procesador</th>
            <th>RAM (GB)</th>
            <th>Almacenamiento</th>
            <th>Sistema operativo</th>
            <th>Licencia SO</th>
            <th>Office</th>
            <th>Fecha compra</th>
            <th>Proveedor</th>
            <th>Costo</th>
            <th>Fin garantía</th>
            <th>Notas</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($assets as $asset)
            <tr>
                <td>{{ $asset->codigo_inventario }}</td>
                <td>{{ $asset->tipo }}</td>
                <td>{{ $asset->marca }}</td>
                <td>{{ $asset->modelo }}</td>
                <td>{{ $asset->department?->nombre }}</td>
                <td>{{ $asset->estado }}</td>
                <td>{{ $asset->hostname }}</td>
                <td>{{ $asset->ip }}</td>
                <td>{{ $asset->mac_address }}</td>
                <td>{{ $asset->procesador }}</td>
                <td>{{ $asset->ram_gb }}</td>
                <td>{{ $asset->almacenamiento }}</td>
                <td>{{ $asset->sistema_operativo }}</td>
                <td>{{ $asset->licencia_so }}</td>
                <td>{{ $asset->office_version }}</td>
                <td>{{ $asset->fecha_compra }}</td>
                <td>{{ $asset->proveedor }}</td>
                <td>{{ $asset->costo }}</td>
                <td>{{ $asset->garantia_fin }}</td>
                <td>{{ $asset->notas }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
