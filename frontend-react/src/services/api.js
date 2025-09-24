// src/services/api.js
import axios from "axios";

// ====================== CONFIG AXIOS ======================
const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || "http://localhost:8000/api", // Assure-toi que le backend est bien sur ce port
  headers: {
    "Content-Type": "application/json",
  },
    withCredentials: true, // <== Important pour Sanctum
});

// Ajouter automatiquement le token stocké dans localStorage
api.interceptors.request.use((config) => {
  const token = localStorage.getItem("access_token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// ====================== AUTH ======================
export const login = async (email, password) => {
  const res = await api.post("/login", { email, password });
  localStorage.setItem("access_token", res.data.access_token);
  return res;
};

export const register = async (name, email, password) => {
  return api.post("/register", { name, email, password });
};

export const logout = () => {
  localStorage.removeItem("access_token");
  return api.post("/logout");
};

// ====================== ATTESTATIONS ======================
export const getAttestations = () => api.get("/attestations");
export const deleteAttestation = (attestationId) =>
  api.delete(`/attestations/${attestationId}`);

// 🔹 Télécharger une attestation (PDF)
export const getEnseignantAttestation = (id) =>
  api.get(`/enseignants/${id}/attestation`, { responseType: "blob" });

export const getEtudiantAttestation = (id) =>
  api.get(`/etudiants/${id}/attestation`, { responseType: "blob" });

export const getStagiaireAttestation = (id) =>
  api.get(`/stagiaires/${id}/attestation`, { responseType: "blob" });

// ====================== ETUDIANTS ======================
export const getEtudiants = () => api.get("/etudiants");
export const getEtudiantById = (id) => api.get(`/etudiants/${id}`);
export const getMyEtudiant = () => api.get("/mon-etudiant");

// ====================== ENSEIGNANTS ======================
export const getEnseignants = () => api.get("/enseignants");
export const getEnseignantById = (id) => api.get(`/enseignants/${id}`);
export const getMyEnseignant = () => api.get("/mon-enseignant");
export const getEnseignantDetail = (id, role) => {
  if (role === "enseignant") return getMyEnseignant();
  return getEnseignantById(id);
};

// ====================== STAGIAIRES ======================
export const getStagiaires = () => api.get("/stagiaires");
export const getStagiaireById = (id) => api.get(`/stagiaires/${id}`);

// ====================== PROFIL ======================
export const getProfile = () => api.get("/user");

export default api;
