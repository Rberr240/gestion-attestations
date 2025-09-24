// src/pages/EnseignantsPrivatePage.jsx
import {
  Box,
  Heading,
  Text,
  SimpleGrid,
  Button,
  VStack,
  Center,
  Spinner,
  Alert,
  AlertIcon,
  useColorModeValue,
  HStack,
  IconButton,
  useToast,
} from "@chakra-ui/react";
import { FaSignOutAlt } from "react-icons/fa";
import { useAuth } from "../context/AuthContext";
import { useNavigate } from "react-router-dom";

// --- Composant réutilisable pour les cartes du tableau de bord ---
const DashboardCard = ({ title, description, buttonText, colorScheme, onClick, bg }) => (
  <Box p={6} shadow="xl" borderWidth="1px" borderRadius="lg" bg={bg}>
    <Heading size="md" mb={2}>
      {title}
    </Heading>
    <Text color="gray.600">{description}</Text>
    <Button mt={4} colorScheme={colorScheme} onClick={onClick} w="full">
      {buttonText}
    </Button>
  </Box>
);

// --- Composant principal ---
const EnseignantsPrivatePage = () => {
  const { user, loading, error, logout } = useAuth();
  const navigate = useNavigate();
  const toast = useToast(); // Hook pour afficher les notifications

  // Couleurs Light/Dark
  const pageBg = useColorModeValue("gray.50", "gray.800");
  const cardBg = useColorModeValue("white", "gray.700");
  const borderColor = useColorModeValue("gray.200", "gray.600");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");

  const profileCardBg = useColorModeValue("blue.50", "gray.600");
  const attestationsCardBg = useColorModeValue("teal.50", "gray.600");
  const statsCardBg = useColorModeValue("purple.50", "gray.600");

  // Redirections / actions des boutons
  const goToProfile = () => navigate("/profile");
  const goToCertificates = () => navigate(`/enseignants/${user?.id}`);
  const goToStats = () => {
    toast({
      title: "En cours de développement",
      description: "Cette fonctionnalité sera disponible bientôt !",
      status: "info",
      duration: 4000,
      isClosable: true,
      position: "top",
    });
  };

  if (loading) {
    return (
      <Center minH="100vh" bg={pageBg}>
        <VStack spacing={4}>
          <Spinner size="xl" thickness="4px" speed="0.65s" color="blue.500" />
          <Text color={textColor}>Chargement du tableau de bord...</Text>
        </VStack>
      </Center>
    );
  }

  if (error) {
    return (
      <Center minH="100vh" bg={pageBg} p={4}>
        <Alert status="error" borderRadius="md" maxW="400px">
          <AlertIcon />
          <Text>Une erreur s'est produite lors du chargement des données.</Text>
        </Alert>
      </Center>
    );
  }

  if (!user) {
    return (
      <Center minH="100vh" bg={pageBg}>
        <Text fontSize="lg" color={textColor}>
          Aucune information utilisateur disponible.
        </Text>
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

        <VStack spacing={6} align="start" mb={8}>
          <HStack spacing={4} align="center">
            <Heading size="xl" color={textColor}>
              Bonjour, {user?.prenom || user?.name}! 👋
            </Heading>
          </HStack>
          <Text fontSize="md" color="gray.500">
            Bienvenue sur votre tableau de bord enseignant.
          </Text>
        </VStack>

        <SimpleGrid columns={{ base: 1, md: 2 }} spacing={6} w="full">
          <DashboardCard
            title="Mon Profil"
            description="Accédez et mettez à jour vos informations personnelles."
            buttonText="Voir mon Profil"
            colorScheme="blue"
            onClick={goToProfile}
            bg={profileCardBg}
          />
          <DashboardCard
            title="Attestations"
            description="Consultez et générez les attestations pour vos étudiants."
            buttonText="Gérer les attestations"
            colorScheme="teal"
            onClick={goToCertificates}
            bg={attestationsCardBg}
          />
          <DashboardCard
            title="Statistiques"
            description="Visualisez le nombre d’attestations générées, les étudiants par classe, etc."
            buttonText="Voir les statistiques"
            colorScheme="purple"
            onClick={goToStats} // <-- affichera le toast
            bg={statsCardBg}
          />
        </SimpleGrid>
      </Box>
    </Center>
  );
};

export default EnseignantsPrivatePage;
