// src/context/AuthContext.jsx
import { createContext, useContext } from "react";

// Création du contexte
export const AuthContext = createContext(null);

// Hook personnalisé pour utiliser le contexte facilement
export const useAuth = () => useContext(AuthContext);
