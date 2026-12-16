<!DOCTYPE html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #1E293B; line-height: 1.5;">
    <h2 style="color: #0A2C55; margin-bottom: 4px;">Nouvelle demande via le site</h2>
    <p style="margin-top: 0;">
        @switch($data['type'])
            @case('urgence') <strong style="color: #C2410C;">URGENCE</strong> @break
            @case('devis') Demande de devis @break
            @default Demande de rappel
        @endswitch
    </p>

    <table cellpadding="6" style="border-collapse: collapse;">
        <tr><td><strong>Nom</strong></td><td>{{ $data['name'] }}</td></tr>
        <tr><td><strong>Téléphone</strong></td><td><a href="tel:{{ preg_replace('/[^\d+]/', '', $data['phone']) }}">{{ $data['phone'] }}</a></td></tr>
        @if (filled($data['email'] ?? null))
            <tr><td><strong>E-mail</strong></td><td>{{ $data['email'] }}</td></tr>
        @endif
        @if (filled($data['city'] ?? null))
            <tr><td><strong>Commune</strong></td><td>{{ $data['city'] }}</td></tr>
        @endif
        @if ($serviceName)
            <tr><td><strong>Service</strong></td><td>{{ $serviceName }}</td></tr>
        @endif
    </table>

    @if (filled($data['message'] ?? null))
        <h3 style="color: #0A2C55;">Message</h3>
        <p style="white-space: pre-line;">{{ $data['message'] }}</p>
    @endif

    <p style="color: #64748B; font-size: 12px;">Envoyé depuis {{ config('app.url') }} le {{ now()->format('d/m/Y à H:i') }}.</p>
</body>
</html>
