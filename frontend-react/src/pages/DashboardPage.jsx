// src/pages/DashboardPage.jsx
import { useEffect, useState, useCallback } from "react";
import {
  Box,
  Heading,
  Button,
  chakra,
  Spinner,
  Center,
  Text,
  Input,
  InputGroup,
  InputLeftElement,
  HStack,
  useToast,
  IconButton,
  SimpleGrid,
  Stat,
  StatLabel,
  StatNumber,
  useColorModeValue,
  Image,
  TableContainer,
} from "@chakra-ui/react";
import { getAttestations, deleteAttestation } from "../services/api";
import { useAuth } from "../context/AuthContext";
import { FaSearch, FaTrash, FaDownload } from "react-icons/fa";
import logo from "../assets/images/logo_app.png";
import axios from "axios";

// Table composants Chakra
const Table = chakra("table");
const Thead = chakra("thead");
const Tbody = chakra("tbody");
const Tr = chakra("tr");
const Th = chakra("th");
const Td = chakra("td");

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL;

export default function DashboardPage() {
  const [allAttestations, setAllAttestations] = useState([]);
  const [filteredAttestations, setFilteredAttestations] = useState([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState("");
  const toast = useToast();
  useAuth();
  const token = localStorage.getItem("access_token");

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const res = await getAttestations();
      setAllAttestations(res.data);
      setFilteredAttestations(res.data);
    } catch (error) {
      console.error("Erreur API attestations", error);
      toast({
        title: "Erreur de chargement",
        description: "Impossible de charger les attestations.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
    } finally {
      setLoading(false);
    }
  }, [toast]);

  useEffect(() => {
    fetchData();
  }, [fetchData]);

  useEffect(() => {
    const results = allAttestations.filter(
      (att) =>
        (att.user?.name?.toLowerCase() || "").includes(searchTerm.toLowerCase()) ||
        (att.type?.toLowerCase() || "").includes(searchTerm.toLowerCase())
    );
    setFilteredAttestations(results);
  }, [searchTerm, allAttestations]);

  const handleGenerate = () => {
    toast({
      title: "Fonction indisponible",
      description: "La génération d'attestation n'est pas implémentée.",
      status: "warning",
      duration: 3000,
      isClosable: true,
    });
  };

  const handleDelete = async (attestationId) => {
    if (!token) {
      toast({
        title: "Non authentifié",
        description: "Vous devez être connecté pour supprimer une attestation.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
      return;
    }
    setLoading(true);
    try {
      await deleteAttestation(attestationId);
      fetchData();
      toast({
        title: "Attestation supprimée",
        description: "L'attestation a été supprimée avec succès.",
        status: "info",
        duration: 3000,
        isClosable: true,
      });
    } catch (error) {
      console.error("Erreur suppression attestation", error);
      toast({
        title: "Erreur",
        description: "Impossible de supprimer l'attestation.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
    } finally {
      setLoading(false);
    }
  };

  const handleDownload = async (attestationId) => {
    if (!token) {
      toast({
        title: "Non authentifié",
        description: "Vous devez être connecté pour télécharger une attestation.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
      return;
    }
    try {
      const res = await axios.get(`${API_BASE_URL}/attestations/${attestationId}/download`, {
        responseType: "blob",
        headers: { Authorization: `Bearer ${token}` },
      });
      const url = window.URL.createObjectURL(new Blob([res.data], { type: "application/pdf" }));
      const link = document.createElement("a");
      link.href = url;
      link.setAttribute("download", `attestation_${attestationId}.pdf`);
      document.body.appendChild(link);
      link.click();
      link.remove();
      toast({
        title: "Téléchargement terminé",
        description: "Votre attestation a été téléchargée.",
        status: "success",
        duration: 3000,
        isClosable: true,
      });
    } catch (err) {
      console.error("Erreur téléchargement", err);
      toast({
        title: "Erreur",
        description: "Impossible de télécharger l'attestation. Vérifiez votre connexion ou votre token.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
    }
  };

  const totalAttestations = allAttestations.length;
  const attestationCounts = allAttestations.reduce((counts, att) => {
    const type = att.type || "Inconnu";
    counts[type] = (counts[type] || 0) + 1;
    return counts;
  }, {});

  const statBgColor = useColorModeValue("white", "gray.700");
  const statBoxShadow = useColorModeValue("sm", "dark-lg");

  return (
    <Box p={6}>
      {/* Header */}
      <HStack justifyContent="space-between" mb={6}>
        <HStack spacing={3} alignItems="center">
          <Image src={logo} alt="Logo Application" boxSize="60px" objectFit="contain" />
          <Heading as="h1" size="xl">
            Tableau de bord
          </Heading>
        </HStack>
        <Button colorScheme="blue" onClick={handleGenerate}>
          Générer une attestation
        </Button>
      </HStack>

      {/* Statistiques */}
      <Box mb={6}>
        <Heading as="h2" size="md" mb={4}>
          Statistiques
        </Heading>
        <SimpleGrid columns={{ base: 1, md: 3 }} spacing={4}>
          <Stat p={5} borderWidth="1px" borderRadius="xl" bg={statBgColor} boxShadow={statBoxShadow}>
            <StatLabel>Total des attestations</StatLabel>
            <StatNumber>{totalAttestations}</StatNumber>
          </Stat>
          {Object.keys(attestationCounts).map((type) => (
            <Stat
              key={type + "_stat"}
              p={5}
              borderWidth="1px"
              borderRadius="xl"
              bg={statBgColor}
              boxShadow={statBoxShadow}
            >
              <StatLabel>{type}</StatLabel>
              <StatNumber>{attestationCounts[type]}</StatNumber>
            </Stat>
          ))}
        </SimpleGrid>
      </Box>

      {/* Recherche */}
      <InputGroup mb={4}>
        <InputLeftElement pointerEvents="none">
          <FaSearch color="gray.300" />
        </InputLeftElement>
        <Input
          placeholder="Rechercher par utilisateur ou type..."
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
        />
      </InputGroup>

      {/* Tableau */}
      <TableContainer borderWidth="1px" borderRadius="xl">
        {loading ? (
          <Center p={6}>
            <Spinner size="lg" />
            <Text ml={3}>Chargement des attestations...</Text>
          </Center>
        ) : (
          <Table w="full" fontSize="sm" sx={{
              borderCollapse: "collapse",
              "th, td": { borderBottom: "1px solid", borderColor: "gray.200", padding: "12px", textAlign: "left", whiteSpace: "nowrap" },
              "thead th": { background: "gray.50", fontWeight: "semibold" },
              "tbody tr:nth-of-type(even)": { background: "gray.50" },
              "tbody tr:hover": { background: "gray.100" },
            }}>
            <Thead>
              <Tr>
                <Th>ID</Th>
                <Th>Utilisateur</Th>
                <Th>Type</Th>
                <Th>Date</Th>
                <Th>Actions</Th>
              </Tr>
            </Thead>
            <Tbody>
              {filteredAttestations.map((att) => (
                <Tr key={att.id}>
                  <Td>{att.id}</Td>
                  <Td>{att.user?.name || "Nom inconnu"}</Td>
                  <Td>{att.type}</Td>
                  <Td>{new Date(att.created_at).toLocaleDateString()}</Td>
                  <Td>
                    <HStack spacing={2}>
                      <IconButton
                        aria-label="Télécharger"
                        icon={<FaDownload />}
                        colorScheme="green"
                        size="sm"
                        onClick={() => handleDownload(att.id)}
                      />
                      <IconButton
                        aria-label="Supprimer"
                        icon={<FaTrash />}
                        colorScheme="red"
                        size="sm"
                        onClick={() => handleDelete(att.id)}
                      />
                    </HStack>
                  </Td>
                </Tr>
              ))}
              {filteredAttestations.length === 0 && !loading && (
                <Tr>
                  <Td colSpan={5}>
                    <Center>Aucune attestation disponible pour cette recherche.</Center>
                  </Td>
                </Tr>
              )}
            </Tbody>
          </Table>
        )}
      </TableContainer>
    </Box>
  );
}
