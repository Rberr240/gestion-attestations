// src/pages/StagiaireDetailPage.jsx
import { useEffect, useState } from "react";
import { useParams, Link } from "react-router-dom";
import {
  Box,
  Heading,
  Text,
  Center,
  Spinner,
  Alert,
  AlertIcon,
  Image,
  VStack,
  HStack,
  Tag,
  Icon,
  Button,
  useColorModeValue,
} from "@chakra-ui/react";
import { FaGraduationCap, FaEnvelope, FaCalendarAlt, FaArrowLeft } from "react-icons/fa";
import api, { getStagiaireById } from "../services/api";

export default function StagiaireDetailPage() {
  const { id } = useParams();
  const [stagiaire, setStagiaire] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchStagiaire = async () => {
      setLoading(true);
      setError(null);
      try {
        const res = await getStagiaireById(id);
        setStagiaire(res.data);
      } catch (err) {
        console.error("Erreur:", err);
        setError(err.response?.data?.message || "Impossible de charger les détails du stagiaire.");
      } finally {
        setLoading(false);
      }
    };
    fetchStagiaire();
  }, [id]);

  const handleDownload = async () => {
    try {
      const token = localStorage.getItem("access_token");
      const res = await api.get(`/stagiaires/${id}/attestation`, {
        responseType: "blob",
        headers: { Authorization: `Bearer ${token}` },
      });

      // Créer un blob et un lien de téléchargement
      const url = window.URL.createObjectURL(new Blob([res.data]));
      const link = document.createElement("a");
      link.href = url;
      link.setAttribute("download", `attestation_${stagiaire.prenom}_${stagiaire.nom}.pdf`);
      document.body.appendChild(link);
      link.click();
      link.remove();
    } catch (err) {
      console.error("Erreur téléchargement attestation :", err);
      alert("Impossible de télécharger l’attestation. Vérifiez que vous êtes connecté.");
    }
  };

  const bgColor = useColorModeValue("gray.50", "gray.800");
  const cardBgColor = useColorModeValue("white", "gray.700");
  const cardShadow = useColorModeValue("xl", "dark-lg");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const subTextColor = useColorModeValue("gray.600", "gray.300");
  const fieldBgColor = useColorModeValue("gray.100", "gray.600");

  if (loading) {
    return (
      <Center minH="100vh" flexDirection="column" gap={4} bg={bgColor}>
        <Spinner size="xl" color="blue.500" />
        <Text color={subTextColor}>Chargement des détails du stagiaire...</Text>
      </Center>
    );
  }

  if (error) {
    return (
      <Center minH="100vh" bg={bgColor}>
        <Alert status="error" width={{ base: "90%", md: "50%" }} borderRadius="lg" shadow="md">
          <AlertIcon />
          {error}
        </Alert>
      </Center>
    );
  }

  if (!stagiaire) {
    return (
      <Center minH="100vh" bg={bgColor}>
        <Alert status="info" width={{ base: "90%", md: "50%" }} borderRadius="lg" shadow="md">
          <AlertIcon />
          Aucun stagiaire trouvé pour l’ID #{id}.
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
      >
        <VStack spacing={6} align="stretch">
          <Image
            borderRadius="full"
            boxSize={{ base: "120px", md: "150px" }}
            src={stagiaire.image || "https://via.placeholder.com/150"}
            alt={`Photo de ${stagiaire.prenom} ${stagiaire.nom}`}
            objectFit="cover"
            mx="auto"
            mb={4}
            border="4px solid"
            borderColor="blue.400"
          />

          <Heading as="h1" size="2xl" color={textColor}>
            {stagiaire.prenom} {stagiaire.nom}
          </Heading>

          <Text fontSize="lg" color={subTextColor}>
            Stagiaire en <Tag colorScheme="blue">{stagiaire.filiere}</Tag>
          </Text>

          <VStack spacing={3} align="flex-start" p={4} bg={fieldBgColor} borderRadius="lg">
            <HStack>
              <Icon as={FaEnvelope} color="blue.500" />
              <Text color={textColor}><strong>Email :</strong> {stagiaire.email}</Text>
            </HStack>
            <HStack>
              <Icon as={FaGraduationCap} color="blue.500" />
              <Text color={textColor}><strong>Filière :</strong> {stagiaire.filiere}</Text>
            </HStack>
            <HStack>
              <Icon as={FaCalendarAlt} color="green.500" />
              <Text color={textColor}><strong>Date début :</strong> {stagiaire.date_debut}</Text>
            </HStack>
            <HStack>
              <Icon as={FaCalendarAlt} color="red.500" />
              <Text color={textColor}><strong>Date fin :</strong> {stagiaire.date_fin}</Text>
            </HStack>
          </VStack>

          <Box display="flex" justifyContent="center" gap={4} flexWrap="wrap">
            <Button colorScheme="blue" onClick={handleDownload}>
              Télécharger l’attestation
            </Button>
            <Button as={Link} to="/stagiaires" leftIcon={<FaArrowLeft />} colorScheme="gray" variant="ghost">
              Retour à la liste
            </Button>
          </Box>
        </VStack>
      </Box>
    </Center>
  );
}
