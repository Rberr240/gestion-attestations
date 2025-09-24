<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Attestation de Stage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
        }

        .logo-wrapper {
            text-align: center;
            margin-top: 20px;
        }

        .logo {
            height: 80px;
            width: auto;
        }

        .page-border {
            border: 4px solid #000;
            padding: 2cm;
            margin: 20px 60px;
            box-sizing: border-box;
            height: calc(100vh - 160px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .document-title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin: 25px 0;
            text-decoration: underline;
        }

        .content {
            line-height: 1.8;
            font-size: 12pt;
            text-align: justify;
        }

        .stagiaire {
            font-size: 14pt;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
            text-decoration: underline;
        }

        .signature {
            text-align: right;
            margin-top: 40px;
        }

        .footer {
            text-align: center;
            font-size: 10pt;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 20px;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Logo -->
    <div class="logo-wrapper">
        <img src="{{ public_path('images/LOGO_FS_NEW_2023.png') }}" class="logo" alt="Logo Faculté des Sciences">
    </div>

    <!-- Encadré principal -->
    <div class="page-border">

        <!-- Titre -->
        <div class="document-title">
            ATTESTATION DE STAGE
        </div>

        <!-- Contenu -->
        <div class="content">
            <p>Je soussigné(e), <span class="bold">{{ $responsable }}</span>, responsable de l’établissement <span class="bold">{{ $etablissement }}</span>, atteste que :</p>

            <p class="stagiaire">{{ $stagiaire->prenom }} {{ $stagiaire->nom }}</p>

            <p>A effectué un stage dans notre établissement du
                <span class="bold">{{ $stagiaire->date_debut }}</span>
                au <span class="bold">{{ $stagiaire->date_fin }}</span>,
                au sein de la filière <span class="bold">{{ $stagiaire->filiere }}</span>.
            </p>

            <p>Cette attestation est délivrée à la demande de l’intéressé(e) pour servir et valoir ce que de droit.</p>
        </div>

        <!-- Signature -->
        <div class="signature">
            <p class="bold">Fait à {{ $etablissement }}, le {{ $date }}</p>
            <p>Signature et cachet de l’établissement</p>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <p>Tel : (212) (0539) 97 24 23 - Fax : (212) (0539) 99 45 00</p>
            <p>Site web : www.fst.ac.ma - Email : contact@fst.ac.ma</p>
            <p>B.P. 2121 - Tétouan - Maroc</p>
        </div>
    </div>

</body>
</html>
