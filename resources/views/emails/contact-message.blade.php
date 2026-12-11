<!DOCTYPE html>
<html lang="fr">
<body style="margin:0;padding:24px;background:#f6f8fb;font-family:Arial,sans-serif;color:#0f1729">
    <table role="presentation" width="100%" style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e3e8ef">
        <tr><td style="background:#0f1729;padding:22px 28px;color:#fff;font-size:18px;font-weight:bold">Nouveau message du site <span style="color:#3dbe86">●</span></td></tr>
        <tr><td style="padding:28px">
            <p style="margin:0 0 16px;font-size:16px"><strong>{{ $contact->subject }}</strong></p>
            <table role="presentation" width="100%" style="font-size:14px;line-height:1.6">
                <tr><td style="color:#6b7689;width:150px">Nom</td><td>{{ $contact->full_name }}</td></tr>
                <tr><td style="color:#6b7689">Entreprise</td><td>{{ $contact->company ?: '—' }}</td></tr>
                <tr><td style="color:#6b7689">E-mail</td><td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td></tr>
                <tr><td style="color:#6b7689">Téléphone</td><td>{{ $contact->phone ?: '—' }}</td></tr>
            </table>
            <p style="margin:22px 0 0;padding:16px;background:#f6f8fb;border-radius:8px;font-size:14px;line-height:1.6">{!! nl2br(e($contact->message)) !!}</p>
        </td></tr>
    </table>
</body>
</html>
