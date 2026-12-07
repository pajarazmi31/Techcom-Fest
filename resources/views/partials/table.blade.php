<div class="panel table-panel">
    <div class="panel-header">
        <div><h3 class="panel-title">{{ $tableTitle }}</h3><p class="panel-subtitle">{{ $tableSubtitle }}</p></div>
        <div class="table-tools"><label class="search-box"><i data-lucide="search"></i><input type="search" placeholder="Cari data..."></label></div>
    </div>
    <div class="table-scroll"><table>
        <thead><tr>@foreach($columns as $column)<th>{{ $column }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($rows as $row)
            <tr>@foreach($row as $cell)<td>{!! $cell !!}</td>@endforeach</tr>
        @endforeach
        </tbody>
    </table></div>
</div>
