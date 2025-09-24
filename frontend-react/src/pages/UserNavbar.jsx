// src/components/UserNavbar.jsx
import { Box, Flex, Button, Text, useColorMode, useColorModeValue, Spinner } from "@chakra-ui/react";
import { Link, useLocation } from "react-router-dom";
import { FaHome, FaUserCircle, FaFileAlt, FaMoon, FaSun } from "react-icons/fa";
import { useAuth } from "../context/AuthContext";

export default function UserNavbar() {
  const { user, loading } = useAuth();
  const location = useLocation();
  const { colorMode, toggleColorMode } = useColorMode();

  const activeBg = useColorModeValue("whiteAlpha.300", "whiteAlpha.300");
  const gradientBg = useColorModeValue(
    "linear(to-r, teal.500, blue.600)",
    "linear(to-r, gray.700, gray.900)"
  );

  if (loading) {
    return (
      <Flex justify="center" align="center" w="full" p={4}>
        <Spinner size="md" color="teal.400" />
      </Flex>
    );
  }

  if (!user || user.role !== "etudiant") return null;

  // ✅ utilise l’ID de l’étudiant connecté
  const navLinks = [
    { to: "/user-page", icon: FaHome, label: "Accueil" },
    { to: "/profile", icon: FaUserCircle, label: "Profil" },
    { to: `/etudiants/${user.id}`, icon: FaFileAlt, label: "Attestation" },
  ];

  return (
    <Box bgGradient={gradientBg} p={4} color="white" shadow="xl" rounded="md" w="full">
      <Flex justify="space-between" align="center" flexWrap="wrap">
        <Text fontWeight="bold" fontSize="xl">
          Espace Étudiant
        </Text>

        <Flex gap={2} flexWrap="wrap">
          {navLinks.map((link) => {
            const IconComponent = link.icon;
            return (
              <Button
                key={link.to}
                as={Link}
                to={link.to}
                size="sm"
                leftIcon={<IconComponent />}
                colorScheme="whiteAlpha"
                variant="solid"
                _hover={{ bg: "whiteAlpha.400" }}
                _active={{ bg: "whiteAlpha.500" }}
                bg={location.pathname === link.to ? activeBg : "transparent"}
              >
                {link.label}
              </Button>
            );
          })}

          <Button
            size="sm"
            colorScheme="whiteAlpha"
            variant="solid"
            leftIcon={colorMode === "light" ? <FaMoon /> : <FaSun />}
            onClick={toggleColorMode}
          />
        </Flex>
      </Flex>
    </Box>
  );
}
