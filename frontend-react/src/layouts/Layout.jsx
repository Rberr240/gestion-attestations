// src/components/Layout.jsx
import { useAuth } from "../context/AuthContext";
import Navbar from "../pages/Navbar";                 // Navbar admin
import UserNavbar from "../pages/UserNavbar";       // Navbar étudiants
import EnseignantsNavbar from "../pages/EnseignantsNavbar"; // Navbar enseignants

export default function Layout({ children }) {
  const { user } = useAuth();

  return (
    <>
      {/* Affichage conditionnel des navbars selon le rôle */}
      {user?.role === "admin" && <Navbar />}
      {user?.role === "etudiant" && <UserNavbar />}
      {user?.role === "enseignant" && <EnseignantsNavbar />}

      {/* Contenu principal */}
      <main>{children}</main>
    </>
  );
}
