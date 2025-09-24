<!DOCTYPE html>
<html>
<head>
    <title>Bienvenue</title>
</head>
<body>
    <h1>Bienvenue dans l'application d'attestations</h1>

    <a href="{{ route('attestation.etudiant', 1) }}">Générer attestation étudiant #1</a><br>
    <a href="{{ route('attestation.enseignant', 1) }}">Générer attestation enseignant #1</a>
</body>
</html>
