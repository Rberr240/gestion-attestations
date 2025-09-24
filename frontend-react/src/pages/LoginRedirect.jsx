import { useEffect } from "react";
import { useAuth } from "../context/AuthContext";
import { useNavigate } from "react-router-dom";
import { Center, Spinner } from "@chakra-ui/react";

const normalizeRole = (role) => {
  if (!role) return null;
  const r = role.toLowerCase();
  if (["teacher", "enseignant"].includes(r)) return "enseignant";
  if (["student", "etudiant"].includes(r)) return "etudiant";
  if (["intern", "stagiaire"].includes(r)) return "stagiaire";
  if (r === "admin") return "admin";
  return null;
};

const LoginRedirect = () => {
  const { user, loading } = useAuth();
  const navigate = useNavigate();

  useEffect(() => {
    if (!user) return;

    const role = normalizeRole(user.role);

    switch (role) {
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
  }, [user, navigate]);

  // Affiche un loader si le user n'est pas encore défini
  if (!user || loading) {
    return (
      <Center minH="100vh">
        <Spinner size="xl" color="blue.500" />
      </Center>
    );
  }

  return null;
};

export default LoginRedirect;
