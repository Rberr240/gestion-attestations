<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ATTESTATION DE TRAVAIL</title>
    <style>
        body {
            font-family: Arial, "Times New Roman", serif;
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

        .grade {
            font-size: 16pt;
            font-weight: bold;
            margin: 30px 0;
            text-align: center;
            text-transform: uppercase;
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

        .underline {
            text-decoration: underline;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Logo en dehors de la bordure -->
    <div class="logo-wrapper">
        <img src="{{ public_path('images/LOGO_FS_NEW_2023.png') }}" class="logo" alt="Logo Faculté des Sciences">
    </div>

    <!-- Bordure contenant tout le reste -->
    <div class="page-border">

        <!-- Titre -->
        <div class="document-title">
            ATTESTATION DE TRAVAIL
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <p>Le Doyen de la Faculté des Sciences de Tétouan,</p>
            <p>Certifie que Mr : <span class="underline bold">{{ $personnel->nom }} {{ $personnel->prenom }}</span></p>
            <p>DOTI : <span class="underline bold">{{ $personnel->doti }}</span></p>
            <p>Exerce à la dite Faculté en qualité de :</p>
            <p class="grade">{{ $personnel->grade }}</p>
            <p>En foi de quoi, cette attestation lui est délivrée, sur sa demande, pour servir et valoir ce que de droit.</p>
        </div>

        <!-- Signature -->
        <div class="signature">
            <p class="bold">Fait à Tétouan, le {{ date('d/m/Y') }}</p>
            <br><br><br>
            <p class="bold">Signature et cachet</p>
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
