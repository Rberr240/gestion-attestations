import { useEffect, useState, useCallback } from "react";
import {
  Box,
  Heading,
  chakra,
  Spinner,
  Center,
  Text,
  Input,
  InputGroup,
  InputLeftElement,
  Button,
  useColorModeValue,
  HStack,
  Icon,
  Flex,
} from "@chakra-ui/react";
import { useNavigate } from "react-router-dom";
import { FaArrowLeft, FaSearch } from "react-icons/fa";
import { FiRefreshCw } from "react-icons/fi";
import { getStagiaires } from "../services/api"; // ✅ utilisation d’api.js

const Table = chakra("table");
const Thead = chakra("thead");
const Tbody = chakra("tbody");
const Tr = chakra("tr");
const Th = chakra("th");
const Td = chakra("td");

export default function StagiairesPage() {
  const [stagiaires, setStagiaires] = useState([]);
  const [filteredStagiaires, setFilteredStagiaires] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [search, setSearch] = useState("");
  const navigate = useNavigate();

  const fetchData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const res = await getStagiaires();
      setStagiaires(res.data || []);
      setFilteredStagiaires(res.data || []);
    } catch (err) {
      console.error("Erreur API stagiaires", err);
      setError(err.response?.data?.message || "Impossible de charger les stagiaires.");
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchData();
  }, [fetchData]);

  useEffect(() => {
    const lowerSearch = search.toLowerCase();
    const filtered = stagiaires.filter(
      (stagiaire) =>
        (stagiaire.nom?.toLowerCase().includes(lowerSearch)) ||
        (stagiaire.prenom?.toLowerCase().includes(lowerSearch)) ||
        (stagiaire.filiere?.toLowerCase().includes(lowerSearch))
    );
    setFilteredStagiaires(filtered);
  }, [search, stagiaires]);

  const bgColor = useColorModeValue("gray.50", "gray.800");
  const cardBgColor = useColorModeValue("white", "gray.700");
  const cardShadow = useColorModeValue("xl", "dark-lg");
  const textColor = useColorModeValue("gray.800", "whiteAlpha.900");
  const subTextColor = useColorModeValue("gray.600", "gray.300");
  const borderColor = useColorModeValue("gray.200", "gray.600");
  const tableHeaderBg = useColorModeValue("gray.50", "gray.700");
  const tableRowEvenBg = useColorModeValue("gray.50", "gray.700");
  const tableRowHoverBg = useColorModeValue("gray.100", "gray.600");

  return (
    <Box p={{ base: 4, md: 6 }} bg={bgColor} minH="100vh">
      <Flex justifyContent="space-between" alignItems="center" mb={6} flexDirection={{ base: "column", md: "row" }} gap={4}>
        <HStack spacing={4}>
          <Button
            leftIcon={<Icon as={FaArrowLeft} />}
            onClick={() => navigate(-1)}
            colorScheme="blue"
            variant="outline"
          >
            Retour
          </Button>
          <Button
            leftIcon={<Icon as={FiRefreshCw} />}
            onClick={fetchData}
            colorScheme="teal"
            variant="solid"
            isLoading={loading}
          >
            Rafraîchir
          </Button>
        </HStack>
        <Heading color={textColor} size="lg" textAlign={{ base: "center", md: "left" }}>
          Liste des Stagiaires
        </Heading>
      </Flex>

      <InputGroup mb={6}>
        <InputLeftElement pointerEvents="none">
          <FaSearch color="gray" />
        </InputLeftElement>
        <Input
          placeholder="Rechercher par nom, prénom ou filière"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          bg={cardBgColor}
          color={textColor}
          borderColor={borderColor}
          _placeholder={{ color: subTextColor }}
        />
      </InputGroup>

      {loading ? (
        <Center p={6}>
          <Spinner size="lg" thickness="4px" speed="0.65s" emptyColor="gray.200" color="blue.500" />
          <Text ml={3} color={subTextColor}>Chargement des stagiaires...</Text>
        </Center>
      ) : error ? (
        <Center p={6}>
          <Text color="red.500">{error}</Text>
        </Center>
      ) : filteredStagiaires.length === 0 ? (
        <Center p={6}>
          <Text color={subTextColor}>Aucun stagiaire trouvé.</Text>
        </Center>
      ) : (
        <Box overflowX="auto" borderWidth="1px" borderRadius="xl" shadow={cardShadow} bg={cardBgColor} borderColor={borderColor}>
          <Table w="full" fontSize="sm" sx={{
            borderCollapse: "collapse",
            "th, td": {
              borderBottom: "1px solid",
              borderColor: borderColor,
              padding: "12px",
              textAlign: "left",
              color: textColor,
            },
            "thead th": { background: tableHeaderBg, fontWeight: "semibold" },
            "tbody tr:nth-of-type(even)": { background: tableRowEvenBg },
            "tbody tr:hover": { background: tableRowHoverBg },
          }}>
            <Thead>
              <Tr>
                <Th color={textColor}>Action</Th>
                <Th color={textColor}>ID</Th>
                <Th color={textColor}>Nom</Th>
                <Th color={textColor}>Prénom</Th>
                <Th color={textColor}>Email</Th>
                <Th color={textColor}>Filière</Th>
              </Tr>
            </Thead>
            <Tbody>
              {filteredStagiaires.map((stagiaire) => (
                <Tr key={stagiaire.id}>
                  <Td>
                    <Button size="sm" colorScheme="blue" onClick={() => navigate(`/stagiaires/${stagiaire.id}`)}>
                      Voir détails
                    </Button>
                  </Td>
                  <Td>{stagiaire.id ?? "-"}</Td>
                  <Td>{stagiaire.nom ?? "-"}</Td>
                  <Td>{stagiaire.prenom ?? "-"}</Td>
                  <Td>{stagiaire.email ?? "-"}</Td>
                  <Td>{stagiaire.filiere ?? "-"}</Td>
                </Tr>
              ))}
            </Tbody>
          </Table>
        </Box>
      )}
    </Box>
  );
}
