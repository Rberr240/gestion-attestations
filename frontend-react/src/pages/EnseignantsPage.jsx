// src/pages/EnseignantsPage.jsx
import { useEffect, useState, useMemo } from "react";
import {
  Box,
  Heading,
  Spinner,
  Center,
  Text,
  Input,
  Button,
  Flex,
  TableContainer,
  Table,
  Thead,
  Tbody,
  Tr,
  Th,
  Td,
  useColorModeValue,
  Icon,
  HStack,
} from "@chakra-ui/react";
import { useNavigate } from "react-router-dom";
import { getEnseignants } from "../services/api";
import { FaArrowLeft, FaSync } from "react-icons/fa";

export default function EnseignantsPage() {
  const [enseignants, setEnseignants] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [search, setSearch] = useState("");
  const navigate = useNavigate();

  const fetchData = async () => {
    setLoading(true);
    setError(null);
    try {
      const res = await getEnseignants();
      setEnseignants(res.data);
    } catch (err) {
      console.error("Erreur API enseignants", err);
      setError("Impossible de charger les enseignants.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchData();
  }, []);

  const filteredEnseignants = useMemo(() => {
    const lowerSearch = search.toLowerCase();
    return enseignants.filter(
      (ens) =>
        ens.nom.toLowerCase().includes(lowerSearch) ||
        ens.prenom.toLowerCase().includes(lowerSearch) ||
        ens.email.toLowerCase().includes(lowerSearch)
    );
  }, [search, enseignants]);

  // Couleurs Light/Dark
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
      <HStack mb={6} spacing={4}>
        <Button
          leftIcon={<Icon as={FaArrowLeft} />}
          onClick={() => navigate(-1)}
          colorScheme="blue"
          variant="outline"
        >
          Retour
        </Button>
        <Button
          leftIcon={<Icon as={FaSync} />}
          onClick={fetchData}
          colorScheme="teal"
          variant="solid"
        >
          Rafraîchir
        </Button>
      </HStack>

      <Heading color={textColor} mb={4}>
        Liste des enseignants
      </Heading>

      <Input
        placeholder="Rechercher par nom, prénom ou email"
        mb={6}
        value={search}
        onChange={(e) => setSearch(e.target.value)}
        bg={cardBgColor}
        color={textColor}
        borderColor={borderColor}
        _placeholder={{ color: subTextColor }}
      />

      {loading ? (
        <Center p={6}>
          <Spinner
            size="lg"
            thickness="4px"
            speed="0.65s"
            emptyColor="gray.200"
            color="blue.500"
          />
          <Text ml={3} color={subTextColor}>
            Chargement des enseignants...
          </Text>
        </Center>
      ) : error ? (
        <Center p={6}>
          <Text color="red.500">{error}</Text>
          <Button onClick={fetchData} ml={4} colorScheme="red">
            Réessayer
          </Button>
        </Center>
      ) : filteredEnseignants.length === 0 ? (
        <Center p={6}>
          <Text color={subTextColor}>
            {search
              ? "Aucun enseignant ne correspond à votre recherche."
              : "Aucun enseignant trouvé."}
          </Text>
        </Center>
      ) : (
        <TableContainer
          borderWidth="1px"
          borderRadius="xl"
          overflowX="auto"
          shadow={cardShadow}
          bg={cardBgColor}
          borderColor={borderColor}
        >
          <Table
            variant="striped"
            colorScheme="gray"
            size="md"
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
                <Th color={textColor}>Email</Th>
              </Tr>
            </Thead>
            <Tbody>
              {filteredEnseignants.map((ens) => (
                <Tr key={ens.id}>
                  <Td>
                    <Button
                      size="sm"
                      colorScheme="blue"
                      onClick={() => navigate(`/enseignants/${ens.id}`)}
                    >
                      Voir détails
                    </Button>
                  </Td>
                  <Td>{ens.id}</Td>
                  <Td>{ens.nom}</Td>
                  <Td>{ens.prenom}</Td>
                  <Td>{ens.email}</Td>
                </Tr>
              ))}
            </Tbody>
          </Table>
        </TableContainer>
      )}
    </Box>
  );
}
