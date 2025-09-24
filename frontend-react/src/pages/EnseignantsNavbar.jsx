// src/components/EnseignantsNavbar.jsx
import { Link, useLocation } from "react-router-dom";
import {
  Box,
  Flex,
  Button,
  Image,
  Text,
  useColorMode,
  useColorModeValue,
} from "@chakra-ui/react";
import { FaHome, FaUserCircle, FaMoon, FaSun, FaIdCard } from "react-icons/fa";
import logo from "../assets/images/logo_app.png";
import { useAuth } from "../context/AuthContext";

// --- Bouton de navigation réutilisable ---
const NavButton = ({ to, icon: IconComponent, label, activePath }) => {
  const activeBg = useColorModeValue("whiteAlpha.300", "whiteAlpha.300");

  return (
    <Button
      as={Link}
      to={to}
      leftIcon={IconComponent && <IconComponent />}
      size="sm"
      colorScheme="whiteAlpha"
      variant="solid"
      bg={activePath === to ? activeBg : "transparent"}
      _hover={{ bg: "whiteAlpha.400" }}
      _active={{ bg: "whiteAlpha.500" }}
      aria-label={label}
    >
      {label}
    </Button>
  );
};

export default function EnseignantsNavbar() {
  const location = useLocation();
  const { colorMode, toggleColorMode } = useColorMode();
  const { user } = useAuth();

  // Liens communs pour tous les utilisateurs
  const navLinks = [
    { to: "/enseignant-page", icon: FaHome, label: "Accueil" },
    { to: "/profile", icon: FaUserCircle, label: "Profil" },
  ];

  return (
    <Box
      bgGradient={useColorModeValue(
        "linear(to-r, teal.500, blue.600)",
        "linear(to-r, gray.700, gray.900)"
      )}
      p={4}
      color="white"
      shadow="xl"
      rounded="md"
      w="full"
    >
      <Flex justify="space-between" align="center" flexWrap="wrap">
        {/* Logo + titre */}
        <Flex align="center" gap={3}>
          <Image src={logo} alt="Logo Faculté des Sciences" boxSize="50px" />
          <Text fontWeight="bold" fontSize="xl" letterSpacing="wide">
            Enseignants
          </Text>
        </Flex>

        {/* Boutons de navigation */}
        <Flex gap={2} mt={{ base: 2, md: 0 }} flexWrap="wrap" justify={{ base: "center", md: "flex-end" }}>
          {navLinks.map((link) => (
            <NavButton
              key={link.to}
              to={link.to}
              icon={link.icon}
              label={link.label}
              activePath={location.pathname}
            />
          ))}

          {/* Lien vers la page detail de l'enseignant connecté */}
          {user && (
            <NavButton
              to={user.role === "admin" ? "/enseignants" : `/enseignants/${user.id}`}
              icon={FaIdCard}
              label="Mon Détail"
              activePath={location.pathname}
            />
          )}

          {/* Toggle mode clair/sombre */}
          <Button
            onClick={toggleColorMode}
            leftIcon={colorMode === "light" ? <FaMoon /> : <FaSun />}
            size="sm"
            colorScheme="whiteAlpha"
            variant="solid"
            _hover={{ bg: "whiteAlpha.400" }}
            _active={{ bg: "whiteAlpha.500" }}
            aria-label="Toggle Dark Mode"
          />
        </Flex>
      </Flex>
    </Box>
  );
}
