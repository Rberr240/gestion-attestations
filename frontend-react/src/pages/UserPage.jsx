// src/pages/UserPage.jsx
import { useEffect, useState } from "react";
import {
  Box,
  Heading,
  Text,
  VStack,
  Center,
  Avatar,
  Divider,
  SimpleGrid,
  Button,
  HStack,
  Badge,
  useColorModeValue,
  Spinner,
  Alert,
  AlertIcon,
  Tabs,
  TabList,
  TabPanels,
  Tab,
  TabPanel,
  IconButton,
  Icon,
} from "@chakra-ui/react";
import { FaSignOutAlt, FaFilePdf, FaGraduationCap, FaUser } from "react-icons/fa";
import { useAuth } from "../context/AuthContext";
import api from "../services/api"; // Assure-toi d’avoir ce fichier configuré

export default function UserPage() {
  const { user:  logout } = useAuth();
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const pageBg = useColorModeValue("gray.50", "gray.800");
  const cardBg = useColorModeValue("white", "gray.700");
  const borderColor = useColorModeValue("gray.200", "gray.600");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const infoBoxBg = useColorModeValue("gray.50", "gray.600");

  const userFieldMap = {
    "Nom": "nom",
    "Prénom": "prenom",
    "Filière": "filiere",
    "Niveau": "niveau",
    "CNE": "cne",
  };

  // Récupération dynamique de l’utilisateur depuis l’API
  useEffect(() => {
    const fetchUser = async () => {
      try {
        setLoading(true);
        setError(null);
        const token = localStorage.getItem("access_token");
        if (!token) throw new Error("Token manquant. Connectez-vous.");

        const res = await api.get("/user", {
          headers: { Authorization: `Bearer ${token}` },
        });

        setUser(res.data);
      } catch (err) {
        console.error("Erreur fetchUser:", err);
        setError("Impossible de charger les informations utilisateur.");
      } finally {
        setLoading(false);
      }
    };

    fetchUser();
  }, []);

  if (loading) {
    return (
      <Center minH="100vh" bg={pageBg}>
        <VStack spacing={4}>
          <Spinner size="xl" thickness="4px" speed="0.65s" color="blue.500" />
          <Text color={textColor}>Chargement des informations...</Text>
        </VStack>
      </Center>
    );
  }

  if (error) {
    return (
      <Center minH="100vh" bg={pageBg} p={4}>
        <Alert status="error" borderRadius="md" maxW="400px">
          <AlertIcon />
          <Text>{error}</Text>
        </Alert>
      </Center>
    );
  }

  if (!user) {
    return (
      <Center minH="100vh" bg={pageBg}>
        <Text fontSize="lg" color={textColor}>Aucune information utilisateur disponible.</Text>
      </Center>
    );
  }

  return (
    <Center minH="100vh" bg={pageBg} p={4}>
      <Box
        w="full"
        maxW="800px"
        p={6}
        bg={cardBg}
        borderRadius="2xl"
        boxShadow="2xl"
        borderWidth="1px"
        borderColor={borderColor}
        position="relative"
      >
        {/* Bouton Déconnexion */}
        <IconButton
          icon={<FaSignOutAlt />}
          aria-label="Déconnexion"
          onClick={logout}
          position="absolute"
          top={4}
          right={4}
          colorScheme="red"
          variant="ghost"
        />

        {/* Avatar et infos principales */}
        <VStack spacing={4} textAlign="center" mb={6}>
          <Avatar size="2xl" name={`${user.prenom} ${user.nom}`} src={user.image || undefined} />
          <Heading size="xl" color={textColor}>Bonjour, {user.prenom || user.nom}! 👋</Heading>
          <HStack spacing={2}>
            <Text fontSize="md" color="gray.500">{user.email || "Email non disponible"}</Text>
            <Badge colorScheme="green" variant="solid" rounded="full">Actif</Badge>
          </HStack>
        </VStack>

        <Divider my={6} />

        {/* Onglets Profil / Documents / À propos */}
        <Tabs isFitted variant="enclosed" colorScheme="blue">
          <TabList mb="1em">
            <Tab fontWeight="bold" color={textColor}><Icon as={FaUser} mr={2} />Profil</Tab>
            <Tab fontWeight="bold" color={textColor}><Icon as={FaFilePdf} mr={2} />Documents</Tab>
            <Tab fontWeight="bold" color={textColor}><Icon as={FaGraduationCap} mr={2} />À propos</Tab>
          </TabList>

          <TabPanels>
            {/* Onglet Profil */}
            <TabPanel>
              <SimpleGrid columns={[1,2]} spacing={4} mb={6}>
                {Object.entries(userFieldMap).map(([label, key]) => (
                  <Box
                    key={key}
                    p={4}
                    borderWidth="1px"
                    borderRadius="lg"
                    textAlign="center"
                    bg={infoBoxBg}
                  >
                    <Text fontWeight="bold" color={textColor}>{label}</Text>
                    <Text>{user[key] || "Non spécifié"}</Text>
                  </Box>
                ))}
              </SimpleGrid>
            </TabPanel>

            {/* Onglet Documents */}
            <TabPanel>
              <VStack spacing={4} align="stretch">
                <Heading size="md" color={textColor}>Documents disponibles</Heading>
                {user.releve ? (
                  <Button
                    as="a"
                    href={user.releve}
                    target="_blank"
                    colorScheme="teal"
                    variant="solid"
                    w="full"
                    leftIcon={<FaFilePdf />}
                  >
                    Télécharger le relevé de notes
                  </Button>
                ) : (
                  <Text fontStyle="italic" color="gray.500">Aucun relevé de notes n'est disponible pour le moment.</Text>
                )}
              </VStack>
            </TabPanel>

            {/* Onglet À propos */}
            <TabPanel>
              <VStack spacing={4} align="start">
                <Heading size="md" color={textColor}>À propos de la Faculté des Sciences</Heading>
                <Text color={textColor}>
                  Notre faculté est un centre d'excellence pour la recherche et l'enseignement supérieur.
                  Nous offrons une formation de qualité en sciences fondamentales et appliquées, préparant nos étudiants aux défis de demain.
                </Text>
                <Text color={textColor}>
                  Notre mission est de vous accompagner tout au long de votre parcours académique,
                  en vous fournissant des ressources pédagogiques, un soutien personnalisé et un environnement propice à la réussite.
                </Text>
                <Text fontStyle="italic" color="gray.500">"La connaissance est un trésor, l'application est la clé qui l'ouvre."</Text>
              </VStack>
            </TabPanel>
          </TabPanels>
        </Tabs>
      </Box>
    </Center>
  );
}
