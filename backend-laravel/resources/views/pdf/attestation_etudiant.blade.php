<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Attestation de Scolarité - {{ $etudiant->nom }} {{ $etudiant->prenom }}</title>
    <style>
        /* Styles généraux pour le corps du document */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #1a202c;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            font-size: 9.5pt;
            box-sizing: border-box;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Conteneur principal sans bordure */
        .container {
            padding: 2cm;
            height: 98%;
            box-sizing: border-box;
            margin: 1%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* En-tête avec logo et informations */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 5px;
        }

        .header .logo {
            width: 70px;
            height: auto;
        }

        .header-info {
            text-align: right;
            font-size: 7.5pt;
        }

        /* Titre principal de l'attestation */
        .title-section {
            text-align: center;
            margin: 15px 0;
        }

        .title-section .main-title {
            font-size: 18pt;
            font-weight: bold;
            color: #0a3d62;
            text-transform: uppercase;
        }

        .title-section .subtitle {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 5px;
        }

        /* Paragraphes de contenu */
        .content {
            margin-top: 15px;
            text-align: justify;
            flex-grow: 1;
        }

        .content p {
            margin-bottom: 8px;
            text-indent: 20px;
        }

        .content strong {
            font-weight: bold;
            color: #0a3d62;
        }

        /* Bloc d'informations de l'étudiant */
        .info-block {
            margin-top: 20px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .info-block p {
            margin: 0;
            text-indent: 0;
        }

        .info-block span {
            font-weight: bold;
        }

        /* Bas de page avec signature et informations légales */
        .footer {
            margin-top: 20px;
            text-align: right;
        }

        .signature-section {
            margin-top: 30px;
            text-align: right;
            font-size: 9.5pt;
        }

        .signature-section p {
            margin: 0;
        }

        .signature-section .signer {
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Numéro de référence */
        .ref-number {
            font-size: 7.5pt;
            text-align: left;
            margin-top: 8px;
            color: #666;
        }

        /* Filigrane (pour un look plus professionnel) */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            color: #d3d3d3;
            font-size: 50pt;
            font-weight: bold;
            opacity: 0.2;
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }

        @page {
            size: A4;
            margin: 0;
        }

        html, body {
            width: 21cm;
            height: 29.7cm;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="watermark">FACULTÉ DES SCIENCES</div>

    <div class="header">
        <img class="logo" src="{{ public_path('images/LOGO_FS_NEW_2023.png') }}" alt="Logo Faculté des Sciences">
        <div class="header-info">
            <p><strong>Royaume du Maroc</strong></p>
            <p><strong>Université Abdelmalek Essaâdi</strong></p>
            <p><strong>Faculté des Sciences de Tétouan</strong></p>
            <p>Tél : +212 5 39 99 99 99</p>
            <p>Fax : +212 5 39 99 99 99</p>
            <p>www.fst.ac.ma</p>
        </div>
    </div>

    <div class="title-section">
        <div class="main-title">Attestation de Scolarité</div>
        <div class="subtitle">Année Universitaire 2024/2025</div>
    </div>

    <div class="content">
        <p>
            Le Doyen de la Faculté des Sciences de Tétouan, Université Abdelmalek Essaâdi, soussigné,
            certifie que l'étudiant(e) dont les références sont ci-dessous :
        </p>

        <div class="info-block">
            <p><span>Nom & Prénom :</span> {{ $etudiant->nom }} {{ $etudiant->prenom }}</p>
            <p><span>Date de naissance :</span> {{ \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') }} à {{ $etudiant->lieu_naissance }}</p>
            <p><span>N° de CNE/Massar :</span> {{ $etudiant->cne }}</p>
            <p><span>N° de CIN :</span> {{ $etudiant->cin }}</p>
            <p><span>Niveau & Filière :</span> {{ $etudiant->niveaux }} - {{ $etudiant->filiere }}</p>
        </div>

        <p>
            est régulièrement inscrit(e) à la Faculté des Sciences de Tétouan, pour l'année
            universitaire <strong>2024/2025</strong> en vue de la préparation de la Licence
            en Sciences et Techniques dans la filière **{{ $etudiant->filiere }}**.
        </p>

        <p>Cette attestation est délivrée pour servir et valoir ce que de droit.</p>
    </div>

    <div class="signature-section">
        <p>Fait à Tétouan, le {{ now()->locale('fr')->isoFormat('LL') }}</p>
        <p class="signer">Le Doyen</p>
    </div>

    <div class="ref-number">
        <p><strong>Réf :</strong> FST/ATT-{{ $attestation->id }}</p>
        <p><strong>Note :</strong> Document généré le {{ now()->locale('fr')->isoFormat('LL') }}</p>
    </div>

</div>

</body>
</html>
