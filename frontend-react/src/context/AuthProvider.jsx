// src/context/AuthProvider.jsx
import { useState, useEffect } from "react";
import { AuthContext } from "./AuthContext";
import api, { getMyEtudiant, getMyEnseignant } from "../services/api";

// --- Normalisation des rôles ---
const normalizeRole = (role) => {
  if (!role) return null;
  const r = role.toLowerCase();
  if (["teacher", "enseignant"].includes(r)) return "enseignant";
  if (["student", "etudiant"].includes(r)) return "etudiant";
  if (["intern", "stagiaire"].includes(r)) return "stagiaire";
  if (r === "admin") return "admin";
  return null;
};

// --- Normalisation des données utilisateur ---
const normalizeUser = (user) => {
  if (!user) return null;

  const base = {
    id: user.id,
    email: user.email || "",
    role: normalizeRole(user.role),
  };

  // Récupération du nom et prénom de manière sécurisée
  let nom = user.nom || "";
  let prenom = user.prenom || "";

  if (!nom && user.name) {
    const parts = user.name.trim().split(" ");
    nom = parts.length > 1 ? parts[parts.length - 1] : user.name;
    prenom = parts.length > 1 ? parts.slice(0, parts.length - 1).join(" ") : "";
  }

  return {
    ...base,
    nom,
    prenom,
    filiere: user.filiere || "",
    niveau: user.niveau || "",
    cne: user.cne || "",
    releve: user.releve || null,
    image: user.image || null,
    etudiant_id: user.id_etudiant || user.id,
  };
};

// --- Provider principal ---
const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const fetchUser = async () => {
    setLoading(true);
    const token = localStorage.getItem("access_token");
    if (!token) {
      setLoading(false);
      return;
    }

    try {
      // Récupération de l'utilisateur connecté
      const res = await api.get("/user");
      let userData = res.data;

      // Récupération des données spécifiques selon le rôle
      const role = normalizeRole(userData.role);
      if (role === "etudiant") {
        const etudiantRes = await getMyEtudiant();
        userData = etudiantRes.data;
      } else if (role === "enseignant") {
        const enseignantRes = await getMyEnseignant();
        userData = enseignantRes.data;
      }

      setUser(normalizeUser(userData));
      setError(null);
    } catch (err) {
      console.error("Erreur fetchUser:", err);
      setUser(null);
      setError(err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchUser();
  }, []);

  // --- Fonction de login ---
  const login = (data) => {
    localStorage.setItem("access_token", data.token || data.access_token);
    const rawUser =
      data.user || data.etudiant || data.enseignant || data.stagiaire || null;
    setUser(normalizeUser(rawUser));
  };

  // --- Fonction de logout ---
  const logout = async () => {
    try {
      await api.post("/logout");
    } catch (err) {
      console.warn("Erreur logout API :", err);
    }
    localStorage.removeItem("access_token");
    setUser(null);
  };

  return (
    <AuthContext.Provider value={{ user, login, logout, loading, error }}>
      {children}
    </AuthContext.Provider>
  );
};

export default AuthProvider;
