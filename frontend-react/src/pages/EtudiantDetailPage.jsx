// src/pages/EtudiantDetailPage.jsx
import { useEffect, useState, useContext } from 'react';
import { useParams, Link } from 'react-router-dom';
import {
  Box, Heading, Text, Center, Spinner, Alert, AlertIcon,
  Image, VStack, HStack, Tag, Icon, Button, useColorModeValue
} from '@chakra-ui/react';
import { FaGraduationCap, FaEnvelope, FaIdCard, FaBirthdayCake, FaArrowLeft } from 'react-icons/fa';

import api, { getEtudiantById } from "../services/api"; 
import { AuthContext } from "../context/AuthContext"; // Contexte Auth

export default function EtudiantDetailPage() {
  const { id } = useParams();
  const { user } = useContext(AuthContext); // Récupérer rôle et ID de l'utilisateur
  const [etudiant, setEtudiant] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchEtudiant = async () => {
      setLoading(true);
      setError(null);
      try {
        let res;
        if (user.role === "admin") {
          // Admin peut accéder à n'importe quel étudiant via ID
          res = await getEtudiantById(id);
        } else if (user.role === "etudiant") {
          // Étudiant récupère sa propre fiche via /mon-etudiant
          res = await api.get("/mon-etudiant");
        } else {
          throw new Error("Rôle non autorisé");
        }
        setEtudiant(res.data);
      } catch (err) {
        console.error("Erreur API étudiant:", err);
        setError("Impossible de charger les détails de l'étudiant. Veuillez réessayer.");
      } finally {
        setLoading(false);
      }
    };
    fetchEtudiant();
  }, [id, user.role]);

  const downloadAttestation = async () => {
    try {
      const token = localStorage.getItem("access_token"); 
      const res = await api.get(
        user.role === "admin" 
          ? `/etudiants/${id}/attestation` 
          : `/mon-etudiant/attestation`,
        { responseType: "blob", headers: { Authorization: `Bearer ${token}` } }
      );

      const url = window.URL.createObjectURL(new Blob([res.data]));
      const link = document.createElement("a");
      link.href = url;
      link.setAttribute("download", `attestation_${etudiant.prenom}_${etudiant.nom}.pdf`);
      document.body.appendChild(link);
      link.click();
      link.remove();
    } catch (err) {
      console.error("Erreur téléchargement attestation :", err);
      alert("Impossible de télécharger l'attestation. Vérifiez votre connexion ou authentification.");
    }
  };

  const bgColor = useColorModeValue("gray.50", "gray.800");
  const cardBgColor = useColorModeValue("white", "gray.700");
  const cardShadow = useColorModeValue("xl", "dark-lg");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const subTextColor = useColorModeValue("gray.600", "gray.300");
  const borderColor = useColorModeValue("gray.200", "gray.600");
  const fieldBgColor = useColorModeValue("gray.100", "gray.600");

  if (loading) {
    return (
      <Center minH="100vh" flexDirection="column" gap={4} bg={bgColor}>
        <Spinner thickness="4px" speed="0.65s" emptyColor="gray.200" color="blue.500" size="xl" />
        <Text color={subTextColor}>Chargement des détails de l'étudiant...</Text>
      </Center>
    );
  }

  if (error) {
    return (
      <Center minH="100vh" bg={bgColor}>
        <Alert status="error" width={{ base: '90%', md: '50%' }} borderRadius="lg" shadow="md">
          <AlertIcon />
          {error}
        </Alert>
      </Center>
    );
  }

  if (!etudiant) {
    return (
      <Center minH="100vh" bg={bgColor}>
        <Alert status="info" width={{ base: '90%', md: '50%' }} borderRadius="lg" shadow="md">
          <AlertIcon />
          Aucun étudiant trouvé.
        </Alert>
      </Center>
    );
  }

  return (
    <Center minH="100vh" bg={bgColor} p={6}>
      <Box
        p={{ base: 6, md: 10 }}
        shadow={cardShadow}
        borderRadius="xl"
        bg={cardBgColor}
        maxW="2xl"
        width="100%"
        textAlign="center"
        borderWidth="1px"
        borderColor={borderColor}
      >
        <VStack spacing={6} align="stretch">
          <Image
            borderRadius="full"
            boxSize={{ base: "120px", md: "150px" }}
            src={etudiant.image || 'https://via.placeholder.com/150'}
            alt={`Photo de ${etudiant.prenom} ${etudiant.nom}`}
            objectFit="cover"
            mx="auto"
            mb={4}
            border="4px solid"
            borderColor="blue.400"
          />
          <Heading as="h1" size={{ base: "xl", md: "2xl" }} color={textColor} textShadow="sm">
            {etudiant.prenom} {etudiant.nom}
          </Heading>

          <Text fontSize={{ base: "md", md: "lg" }} color={subTextColor}>
            Détails de l’étudiant <Tag size="md" colorScheme="blue" variant="solid">#{etudiant.cne}</Tag>
          </Text>

          <VStack spacing={3} align="flex-start" p={4} bg={fieldBgColor} borderRadius="lg">
            <HStack>
              <Icon as={FaIdCard} color="blue.500" />
              <Text fontSize="md" color={textColor}><strong>CIN :</strong> {etudiant.cin}</Text>
            </HStack>
            <HStack>
              <Icon as={FaBirthdayCake} color="blue.500" />
              <Text fontSize="md" color={textColor}><strong>Date de naissance :</strong> {etudiant.date_naissance}</Text>
            </HStack>
            <HStack>
              <Icon as={FaGraduationCap} color="blue.500" />
              <Text fontSize="md" color={textColor}><strong>Filière :</strong> {etudiant.filiere}</Text>
            </HStack>
            <HStack>
              <Icon as={FaGraduationCap} color="blue.500" />
              <Text fontSize="md" color={textColor}><strong>Niveau :</strong> {etudiant.niveaux}</Text>
            </HStack>
            <HStack>
              <Icon as={FaEnvelope} color="blue.500" />
              <Text fontSize="md" color={textColor}>
                <strong>Email :</strong>{" "}
                <a href={`mailto:${etudiant.email}`} style={{ color: '#3182CE' }}>
                  {etudiant.email}
                </a>
              </Text>
            </HStack>
          </VStack>

          <Box display="flex" alignItems="center" gap={4} justifyContent="center" mt={4} flexWrap="wrap">
            {etudiant.releve && (
              <a
                href={etudiant.releve}
                target="_blank"
                rel="noopener noreferrer"
                style={{ color: '#3182CE', textDecoration: 'underline' }}
              >
                <Button colorScheme="blue" variant="outline">
                  Voir le relevé de notes
                </Button>
              </a>
            )}
            <Button colorScheme="blue" onClick={downloadAttestation}>
              Télécharger l’attestation de scolarité
            </Button>
          </Box>

          <Button
            as={Link}
            to="/etudiants"
            leftIcon={<FaArrowLeft />}
            colorScheme="gray"
            variant="ghost"
            mt={4}
          >
            Retour à la liste
          </Button>
        </VStack>
      </Box>
    </Center>
  );
}
