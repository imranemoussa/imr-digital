@if (setting('maintenance_enabled'))
    <a href="{{ \App\Filament\Pages\SystemMaintenance::getUrl() }}" style="display:inline-flex;align-items:center;gap:8px;margin-inline-start:12px;padding:4px 12px;border-radius:999px;background:rgb(254 243 199);color:rgb(146 64 14);font-size:12px;font-weight:600">
        <span style="width:8px;height:8px;border-radius:50%;background:rgb(245 158 11)"></span>
        Site public en maintenance
    </a>
@endif
