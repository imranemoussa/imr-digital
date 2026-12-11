<!DOCTYPE html>
<html lang="fr">
<body style="margin:0;padding:24px;background:#f6f8fb;font-family:Arial,sans-serif;color:#0f1729">
    <table role="presentation" width="100%" style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e3e8ef">
        <tr><td style="background:#0f1729;padding:22px 28px;color:#fff;font-size:18px;font-weight:bold">Nouvelle demande de démo <span style="color:#3dbe86">●</span></td></tr>
        <tr><td style="padding:28px">
            <table role="presentation" width="100%" style="font-size:14px;line-height:1.6">
                <tr><td style="color:#6b7689;width:150px">Logiciel</td><td><strong>{{ $demo->product?->name ?? 'Non précisé' }}</strong></td></tr>
                <tr><td style="color:#6b7689">Nom</td><td>{{ $demo->full_name }}</td></tr>
                <tr><td style="color:#6b7689">Entreprise</td><td>{{ $demo->company }} @if ($demo->company_size) ({{ \App\Models\DemoRequest::companySizes()[$demo->company_size] ?? $demo->company_size }}) @endif</td></tr>
                <tr><td style="color:#6b7689">Fonction</td><td>{{ $demo->job_title ?: '—' }}</td></tr>
                <tr><td style="color:#6b7689">E-mail</td><td><a href="mailto:{{ $demo->email }}">{{ $demo->email }}</a></td></tr>
                <tr><td style="color:#6b7689">Téléphone</td><td>{{ $demo->phone ?: '—' }}</td></tr>
            </table>
            @if ($demo->message)
                <p style="margin:22px 0 0;padding:16px;background:#f6f8fb;border-radius:8px;font-size:14px;line-height:1.6">{!! nl2br(e($demo->message)) !!}</p>
            @endif
            <p style="margin:26px 0 0"><a href="{{ url('/admin/demo-requests/'.$demo->id) }}" style="display:inline-block;padding:12px 20px;background:#2a9d6f;color:#fff;border-radius:999px;text-decoration:none;font-weight:bold">Ouvrir dans l'administration</a></p>
        </td></tr>
    </table>
</body>
</html>
