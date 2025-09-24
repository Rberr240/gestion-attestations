import React, { useState, useContext, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import {
  Box,
  Button,
  FormControl,
  FormLabel,
  Input,
  VStack,
  useToast,
  Heading,
  Text,
  Link,
  useColorModeValue,
  Center,
} from "@chakra-ui/react";
import { AuthContext } from "../context/AuthContext.jsx";
import { login as apiLogin, register as apiRegister } from "../services/api";

const LoginPage = () => {
  const [isLoginView,] = useState(true);
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [name, setName] = useState("");
  const [isLoading, setIsLoading] = useState(false);

  const toast = useToast();
  const navigate = useNavigate();
  const { login, user, loading } = useContext(AuthContext);

  // Redirection automatique si l'utilisateur est déjà connecté
  useEffect(() => {
    if (loading || !user) return;

    switch (user.role?.toLowerCase()) {
      case "admin":
        navigate("/dashboard", { replace: true });
        break;
      case "enseignant":
        navigate("/enseignant-page", { replace: true });
        break;
      case "etudiant":
      case "stagiaire":
        navigate("/user-page", { replace: true });
        break;
      default:
        navigate("/login", { replace: true });
    }
  }, [user, loading, navigate]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setIsLoading(true);

    try {
      let res;
      if (isLoginView) res = await apiLogin(email, password);
      else res = await apiRegister(name, email, password);

      // Mise à jour du contexte Auth
      login({ token: res.data.access_token, user: res.data.user });

      toast({
        title: isLoginView ? "Connexion réussie" : "Inscription réussie",
        description: !isLoginView
          ? "Votre compte a été créé et vous êtes connecté."
          : "",
        status: "success",
        duration: 3000,
        isClosable: true,
      });
    } catch (error) {
      toast({
        title: "Erreur",
        description:
          error.response?.data?.message ||
          "Une erreur est survenue. Veuillez réessayer.",
        status: "error",
        duration: 3000,
        isClosable: true,
      });
    } finally {
      setIsLoading(false);
    }
  };

  const formBgColor = useColorModeValue("white", "gray.700");
  const formBoxShadow = useColorModeValue("lg", "dark-lg");

  return (
    <Center minH="100vh" bg={useColorModeValue("gray.50", "gray.900")}>
      <Box
        p={8}
        maxWidth="450px"
        w="full"
        borderRadius="xl"
        bg={formBgColor}
        boxShadow={formBoxShadow}
      >
        <VStack spacing={6}>
          <Heading as="h1" size="xl" textAlign="center">
            {isLoginView ? "Connexion" : "Créer un compte"}
          </Heading>
          <Text color="gray.500" textAlign="center">
            {isLoginView
              ? "Connectez-vous pour gérer vos attestations."
              : "Créez un compte pour commencer."}
          </Text>

          <form onSubmit={handleSubmit} style={{ width: "100%" }}>
            <VStack spacing={4}>
              {!isLoginView && (
                <FormControl isRequired>
                  <FormLabel>Nom complet</FormLabel>
                  <Input
                    type="text"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    autoComplete="name"
                    isDisabled={isLoading}
                  />
                </FormControl>
              )}

              <FormControl isRequired>
                <FormLabel>Email</FormLabel>
                <Input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  autoComplete="email"
                  isDisabled={isLoading}
                />
              </FormControl>

              <FormControl isRequired>
                <FormLabel>Mot de passe</FormLabel>
                <Input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  autoComplete={isLoginView ? "current-password" : "new-password"}
                  isDisabled={isLoading}
                />
              </FormControl>

              <Button
                type="submit"
                colorScheme="blue"
                width="full"
                isLoading={isLoading}
                loadingText={isLoginView ? "Connexion..." : "Inscription..."}
              >
                {isLoginView ? "Connexion" : "Créer un compte"}
              </Button>
            </VStack>
          </form>

          
        </VStack>
      </Box>
    </Center>
  );
};

export default LoginPage;
