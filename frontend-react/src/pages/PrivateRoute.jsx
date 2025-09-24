import { Navigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { Spinner, Center } from "@chakra-ui/react";

const PrivateRoute = ({ children, allowedRoles }) => {
  const { user, loading } = useAuth();

  // Affichage d'un loader pendant la récupération du profil utilisateur
  if (loading) {
    return (
      <Center h="100vh">
        <Spinner size="xl" />
      </Center>
    );
  }

  // Si l'utilisateur n'est pas connecté → redirection vers la page login
  if (!user) return <Navigate to="/login" replace />;

  // Si l'utilisateur n'a pas le rôle autorisé → redirection selon son rôle
  if (allowedRoles && !allowedRoles.includes(user.role)) {
    switch (user.role) {
      case "admin":
        return <Navigate to="/dashboard" replace />;
      case "enseignant":
        return <Navigate to="/enseignant-page" replace />; // Page dédiée aux enseignants
      case "etudiant":
      case "stagiaire":
        return <Navigate to="/user-page" replace />; // Page dédiée aux étudiants/stagiaires
      default:
        return <Navigate to="/login" replace />; // Redirection par défaut
    }
  }

  // Si tout est ok → affichage de l'enfant
  return children;
};

export default PrivateRoute;
