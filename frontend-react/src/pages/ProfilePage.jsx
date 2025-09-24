// src/pages/ProfilePage.jsx
import {
  Box,
  Heading,
  Text,
  Center,
  Spinner,
  Button,
  VStack,
  Flex,
  Avatar,
  Divider,
  Icon,
  useColorModeValue,
} from "@chakra-ui/react";
import { FaEnvelope, FaUser, FaSignOutAlt } from "react-icons/fa";
import { useAuth } from "../context/AuthContext";
import { useNavigate } from "react-router-dom";

export default function ProfilePage() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  const cardBg = useColorModeValue("white", "gray.700");
  const borderColor = useColorModeValue("gray.200", "gray.600");
  const pageBg = useColorModeValue("gray.50", "gray.800");
  const infoBg = useColorModeValue("gray.100", "gray.600");
  const infoColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const subTextColor = useColorModeValue("gray.500", "gray.300");

  const handleLogout = () => {
    logout();
    navigate("/login");
  };

  if (!user) {
    return (
      <Center minH="100vh" bg={pageBg}>
        <Spinner size="xl" />
      </Center>
    );
  }

  const fullName = `${user.prenom || ""} ${user.nom || ""}`.trim() || "Nom inconnu";
  const email = user.email || "Email inconnu";
  const role = user.role || "Rôle inconnu";

  return (
    <Center minH="100vh" bg={pageBg} p={4}>
      <Box
        p={8}
        bg={cardBg}
        borderRadius="xl"
        boxShadow="xl"
        maxW="md"
        w="full"
        borderWidth="1px"
        borderColor={borderColor}
      >
        <VStack spacing={6}>
          <Avatar
            size="2xl"
            name={fullName}
            src={
              user.image
                ? user.image
                : `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=4c51bf&color=fff&bold=true`
            }
          />

          <Heading as="h1" size="xl" textAlign="center">
            {fullName}
          </Heading>
          <Text fontSize="md" color={subTextColor} textAlign="center">
            Gérant d'attestations
          </Text>

          <Divider my={4} />

          <VStack spacing={4} align="stretch" w="full">
            <Flex alignItems="center" p={3} bg={infoBg} borderRadius="md">
              <Icon as={FaEnvelope} mr={3} color="purple.500" />
              <VStack align="start" spacing={0}>
                <Text fontSize="sm" fontWeight="bold" color={infoColor}>
                  Email
                </Text>
                <Text fontSize="md" color={infoColor}>
                  {email}
                </Text>
              </VStack>
            </Flex>

            <Flex alignItems="center" p={3} bg={infoBg} borderRadius="md">
              <Icon as={FaUser} mr={3} color="purple.500" />
              <VStack align="start" spacing={0}>
                <Text fontSize="sm" fontWeight="bold" color={infoColor}>
                  Rôle
                </Text>
                <Text fontSize="md" textTransform="capitalize" color={infoColor}>
                  {role}
                </Text>
              </VStack>
            </Flex>
          </VStack>

          <Button
            leftIcon={<FaSignOutAlt />}
            colorScheme="red"
            variant="solid"
            mt={6}
            w="full"
            size="lg"
            onClick={handleLogout}
          >
            Déconnexion
          </Button>
        </VStack>
      </Box>
    </Center>
  );
}
