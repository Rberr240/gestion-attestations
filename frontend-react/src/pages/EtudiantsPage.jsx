import { useEffect, useState } from "react";
import {
  Box,
  Heading,
  chakra,
  Spinner,
  Center,
  Text,
  Input,
  Button,
  useColorModeValue,
  HStack,
  Icon,
  Flex,
} from "@chakra-ui/react";
import { useNavigate } from "react-router-dom";
import { getEtudiants } from "../services/api";
import { FaArrowLeft } from "react-icons/fa";
import { FiRefreshCw } from "react-icons/fi";

const Table = chakra("table");
const Thead = chakra("thead");
const Tbody = chakra("tbody");
const Tr = chakra("tr");
const Th = chakra("th");
const Td = chakra("td");

export default function EtudiantsPage() {
  const [etudiants, setEtudiants] = useState([]);
  const [filteredEtudiants, setFilteredEtudiants] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [search, setSearch] = useState("");
  const navigate = useNavigate();

  const fetchData = async () => {
    setLoading(true);
    setError(null);
    try {
      const res = await getEtudiants();
      setEtudiants(res.data);
      setFilteredEtudiants(res.data);
    } catch (err) {
      console.error("Erreur API étudiants", err);
      setError("Impossible de charger les étudiants.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchData();
  }, []);

  useEffect(() => {
    const lowerSearch = search.toLowerCase();
    const filtered = etudiants.filter(
      (etu) =>
        etu.nom.toLowerCase().includes(lowerSearch) ||
        etu.prenom.toLowerCase().includes(lowerSearch) ||
        etu.cne.toLowerCase().includes(lowerSearch)
    );
    setFilteredEtudiants(filtered);
  }, [search, etudiants]);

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
      <Flex justifyContent="space-between" alignItems="center" mb={6} flexWrap="wrap">
        <HStack spacing={4} mb={{ base: 4, md: 0 }}>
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
        <Heading color={textColor} size="lg">
          Liste des étudiants
        </Heading>
      </Flex>

      <Input
        placeholder="Rechercher par nom, prénom ou CNE"
        mb={6}
        value={search}
        onChange={(e) => setSearch(e.target.value)}
        bg={cardBgColor}
        color={textColor}
        borderColor={borderColor}
        _placeholder={{ color: subTextColor }}
      />

      {loading ? (
        <Center p={6} flexDirection="row" gap={3}>
          <Spinner size="lg" thickness="4px" speed="0.65s" emptyColor="gray.200" color="blue.500" />
          <Text color={subTextColor}>Chargement des étudiants...</Text>
        </Center>
      ) : error ? (
        <Center p={6}>
          <Text color="red.500">{error}</Text>
        </Center>
      ) : filteredEtudiants.length === 0 ? (
        <Center p={6}>
          <Text color={subTextColor}>Aucun étudiant trouvé.</Text>
        </Center>
      ) : (
        <Box
          overflowX="auto"
          borderWidth="1px"
          borderRadius="xl"
          shadow={cardShadow}
          bg={cardBgColor}
          borderColor={borderColor}
        >
          <Table
            w="full"
            fontSize="sm"
            sx={{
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
            }}
          >
            <Thead>
              <Tr>
                <Th color={textColor}>Action</Th>
                <Th color={textColor}>ID</Th>
                <Th color={textColor}>Nom</Th>
                <Th color={textColor}>Prénom</Th>
                <Th color={textColor}>CNE</Th>
                <Th color={textColor}>Filière</Th>
              </Tr>
            </Thead>
            <Tbody>
              {filteredEtudiants.map((etu) => (
                <Tr key={etu.id}>
                  <Td>
                    <Button
                      size="sm"
                      colorScheme="blue"
                      onClick={() => navigate(`/etudiants/${etu.id}`)}
                    >
                      Voir détails
                    </Button>
                  </Td>
                  <Td>{etu.id}</Td>
                  <Td>{etu.nom}</Td>
                  <Td>{etu.prenom}</Td>
                  <Td>{etu.cne}</Td>
                  <Td>{etu.filiere}</Td>
                </Tr>
              ))}
            </Tbody>
          </Table>
        </Box>
      )}
    </Box>
  );
}
