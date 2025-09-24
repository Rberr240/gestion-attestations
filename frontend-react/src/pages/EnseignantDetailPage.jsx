// src/pages/EnseignantDetailPage.jsx
import { useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import {
  Box,
  Heading,
  Text,
  Center,
  Spinner,
  Alert,
  AlertIcon,
  VStack,
  HStack,
  Tag,
  Icon,
  Button,
  Flex,
  useColorModeValue,
} from "@chakra-ui/react";
import {
  FaUserTie,
  FaGraduationCap,
  FaIdCard,
  FaAddressCard,
  FaEnvelope,
} from "react-icons/fa";
import api, { getEnseignantDetail } from "../services/api";
import { useAuth } from "../context/AuthContext";

export default function EnseignantDetailPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const { user } = useAuth();
  const [enseignant, setEnseignant] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const bgColor = useColorModeValue("gray.50", "gray.800");
  const cardBgColor = useColorModeValue("white", "gray.700");
  const fieldBgColor = useColorModeValue("gray.100", "gray.600");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const borderColor = useColorModeValue("gray.200", "gray.600");

  useEffect(() => {
    if (!user) return;

    const fetchEnseignant = async () => {
      setLoading(true);
      setError(null);
      try {
        const res = await getEnseignantDetail(id, user.role);
        setEnseignant(res.data);
      } catch (err) {
        console.error("Erreur de récupération de l'enseignant:", err);
        setError(
          "Impossible de charger les détails de l'enseignant. Veuillez réessayer."
        );
      } finally {
        setLoading(false);
      }
    };

    fetchEnseignant();
  }, [id, user]);

  const downloadAttestation = async () => {
    try {
      const token = localStorage.getItem("access_token");
      if (!token) throw new Error("Token manquant. Connectez-vous.");

      if (!enseignant && user.role !== "etudiant") return;

      const url =
        user.role === "etudiant"
          ? `/etudiants/${user.id}/attestation`
          : `/enseignants/${enseignant.id}/attestation`;

      const res = await api.get(url, {
        responseType: "blob",
        headers: { Authorization: `Bearer ${token}` },
      });

      const blobUrl = window.URL.createObjectURL(
        new Blob([res.data], { type: "application/pdf" })
      );
      const link = document.createElement("a");
      link.href = blobUrl;
      link.setAttribute(
        "download",
        user.role === "etudiant"
          ? `attestation_etudiant_${user.nom || user.id}.pdf`
          : `attestation_enseignant_${enseignant.prenom || "prenom"}_${
              enseignant.nom || "nom"
            }.pdf`
      );
      document.body.appendChild(link);
      link.click();
      link.remove();
    } catch (err) {
      console.error("Erreur téléchargement attestation:", err);
      alert(
        "Impossible de télécharger l’attestation. Vérifiez votre connexion ou votre authentification."
      );
    }
  };

  if (loading) {
    return (
      <Center height="100vh" flexDirection="column" gap={4} bg={bgColor}>
        <Spinner
          thickness="4px"
          speed="0.65s"
          emptyColor="gray.200"
          color="purple.500"
          size="xl"
        />
        <Text color="gray.600">Chargement des détails de l'enseignant...</Text>
      </Center>
    );
  }

  if (error) {
    return (
      <Center height="100vh" bg={bgColor}>
        <Alert
          status="error"
          width={{ base: "90%", md: "50%" }}
          borderRadius="lg"
          shadow="md"
        >
          <AlertIcon />
          {error}
        </Alert>
      </Center>
    );
  }

  if (!enseignant) {
    return (
      <Center height="100vh" bg={bgColor}>
        <Alert
          status="info"
          width={{ base: "90%", md: "50%" }}
          borderRadius="lg"
          shadow="md"
        >
          <AlertIcon />
          Aucun enseignant trouvé pour l'ID #{id}.
        </Alert>
      </Center>
    );
  }

  return (
    <Center minH="100vh" bg={bgColor} p={6}>
      <Box
        p={{ base: 6, md: 10 }}
        shadow="xl"
        borderRadius="xl"
        bg={cardBgColor}
        maxW="2xl"
        width="100%"
        textAlign="center"
        borderWidth="1px"
        borderColor={borderColor}
      >
        <Flex justifyContent="flex-start" mb={6}>
          <Button onClick={() => navigate(-1)} colorScheme="gray">
            Retour
          </Button>
        </Flex>

        <VStack spacing={6} align="stretch">
          <Icon
            as={FaUserTie}
            boxSize={{ base: "120px", md: "150px" }}
            color="purple.500"
            mx="auto"
            mb={4}
            border="4px solid"
            borderColor="purple.400"
            borderRadius="full"
            p={4}
          />

          <Heading
            as="h1"
            size={{ base: "xl", md: "2xl" }}
            color={textColor}
            textShadow="sm"
          >
            {enseignant.prenom} {enseignant.nom}
          </Heading>

          <Text fontSize={{ base: "md", md: "lg" }} color="gray.600">
            Détails de l’enseignant{" "}
            <Tag size="md" colorScheme="purple" variant="solid">
              {enseignant.grade}
            </Tag>
          </Text>

          <VStack spacing={3} align="flex-start" p={4} bg={fieldBgColor} borderRadius="lg">
            <HStack>
              <Icon as={FaEnvelope} color="purple.500" />
              <Text fontSize="md">
                <strong>email :</strong> {enseignant.gmail || "Non renseigné"}
              </Text>
            </HStack>
            <HStack>
              <Icon as={FaAddressCard} color="purple.500" />
              <Text fontSize="md">
                <strong>CIN :</strong> {enseignant.cin || "Non renseigné"}
              </Text>
            </HStack>
            <HStack>
              <Icon as={FaIdCard} color="purple.500" />
              <Text fontSize="md">
                <strong>DOTI :</strong> {enseignant.doti || "Non renseigné"}
              </Text>
            </HStack>
            <HStack>
              <Icon as={FaGraduationCap} color="purple.500" />
              <Text fontSize="md">
                <strong>Département :</strong> {enseignant.departement || "Non renseigné"}
              </Text>
            </HStack>
          </VStack>

          <Button colorScheme="purple" size="lg" mt={6} onClick={downloadAttestation}>
            Télécharger l’attestation de travail
          </Button>
        </VStack>
      </Box>
    </Center>
  );
}
