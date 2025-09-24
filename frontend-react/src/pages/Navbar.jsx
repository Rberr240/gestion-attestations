import { Link, useLocation } from "react-router-dom";
import {
  Box,
  Flex,
  Button,
  Image,
  Text,
  useColorMode,
  useColorModeValue
} from "@chakra-ui/react";
import { FaHome, FaUserGraduate, FaChalkboardTeacher, FaUserCircle, FaMoon, FaSun, FaUserTie } from "react-icons/fa";
import logo from "../assets/images/logo_app.png";

export default function Navbar() {
  const location = useLocation();
  const { colorMode, toggleColorMode } = useColorMode();
  const activeBg = useColorModeValue("whiteAlpha.300", "whiteAlpha.300");

  // Define the navigation links and their icons
  const navLinks = [
    { to: "/dashboard", icon: FaHome, label: "Dashboard" },
    { to: "/etudiants", icon: FaUserGraduate, label: "Étudiants" },
    { to: "/enseignants", icon: FaChalkboardTeacher, label: "Enseignants" },
    { to: "/stagiaires", icon: FaUserTie, label: "Stagiaires" }, // ← ajouté ici
    { to: "/profile", icon: FaUserCircle, label: "Profil" },
  ];

  return (
    <Box
      bgGradient={useColorModeValue("linear(to-r, teal.500, blue.600)", "linear(to-r, gray.700, gray.900)")}
      p={4}
      color="white"
      shadow="xl"
      rounded="md"
      w="full"
    >
      <Flex justify="space-between" align="center" flexWrap="wrap">
        {/* Logo + Titre */}
        <Flex align="center" gap={3}>
          <Image src={logo} alt="Logo Faculté des Sciences" boxSize="50px" objectFit="contain" />
          <Text fontWeight="bold" fontSize="xl" letterSpacing="wide">
            Faculté des Sciences
          </Text>
        </Flex>

        {/* Boutons de navigation */}
        <Flex gap={2} mt={{ base: 2, md: 0 }} flexWrap="wrap" justify={{ base: 'center', md: 'flex-end' }}>
          {navLinks.map((link) => (
            <Button
              key={link.to}
              as={Link}
              to={link.to}
              colorScheme="whiteAlpha"
              variant="solid"
              size="sm"
              leftIcon={<link.icon />}
              _hover={{ bg: "whiteAlpha.400" }}
              _active={{ bg: "whiteAlpha.500" }}
              bg={location.pathname === link.to ? activeBg : "transparent"}
            >
              {link.label}
            </Button>
          ))}
          <Button
            onClick={toggleColorMode}
            colorScheme="whiteAlpha"
            variant="solid"
            size="sm"
            leftIcon={colorMode === "light" ? <FaMoon /> : <FaSun />}
            _hover={{ bg: "whiteAlpha.400" }}
            _active={{ bg: "whiteAlpha.500" }}
          >
            {colorMode === "light" ? "" : ""}
          </Button>
        </Flex>
      </Flex>
    </Box>
  );
}
