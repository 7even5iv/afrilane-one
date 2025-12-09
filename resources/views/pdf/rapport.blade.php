<!DOCTYPE html>
<html>
<head>
    <title>Rapport d'Intervention</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #d35400; }
        .info-box { width: 100%; margin-bottom: 20px; }
        .info-box td { padding: 5px; vertical-align: top; }
        .client-box { background-color: #f0f0f0; padding: 10px; border-radius: 5px; }
        .content { margin-top: 20px; border: 1px solid #ddd; padding: 15px; }
        .signature-section { margin-top: 50px; text-align: right; }
        .signature-img { width: 150px; height: auto; border-bottom: 1px solid #000; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">AFRILANE NETWORK EXPERT</div>
        <p>Expertise Réseaux, Systèmes & Sécurité<br>Douala, Cameroun</p>
    </div>

    <table class="info-box">
        <tr>
            <td width="50%">
                <strong>TECHNICIEN :</strong><br>
                {{ $intervention->technicien->name }}<br>
                Email: {{ $intervention->technicien->email }}
            </td>
            <td width="50%">
                <div class="client-box">
                    <strong>CLIENT :</strong><br>
                    {{ $intervention->client->nom_entreprise }}<br>
                    Attn: {{ $intervention->client->contact_personne }}<br>
                    {{ $intervention->client->adresse }}
                </div>
            </td>
        </tr>
    </table>

    <h2 style="border-bottom: 2px solid #d35400;">RAPPORT D'INTERVENTION #{{ $intervention->id }}</h2>

    <p><strong>Date de fin :</strong> {{ \Carbon\Carbon::parse($intervention->date_fin)->format('d/m/Y à H:i') }}</p>
    <p><strong>Objet :</strong> {{ $intervention->titre }}</p>

    <div class="content">
        <h3>Description des travaux :</h3>
        <p>{{ $intervention->description }}</p>
    </div>

    <table style="width: 100%; margin-top: 50px;">
        <tr>
            <td style="text-align: left; width: 50%;">
                <strong>Visa AFRILANE</strong><br><br><br>
                <em>Validé système</em>
            </td>
            <td style="text-align: right; width: 50%;">
                <strong>Signature du Client</strong><br>
                <br>
                <!-- On affiche l'image de la signature -->
                @if($intervention->signature_client_path)
                    <img src="{{ public_path('storage/'.$intervention->signature_client_path) }}" class="signature-img">
                @else
                    Pas de signature
                @endif
            </td>
        </tr>
    </table>

    <div style="position: absolute; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777;">
        Ce document est généré électroniquement par la plateforme AFRILANE ONE.
    </div>

</body>
</html>