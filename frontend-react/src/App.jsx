// src/App.jsx
import { BrowserRouter as Router, Routes, Route, Navigate } from "react-router-dom";
import { ChakraProvider } from "@chakra-ui/react";
import PrivateRoute from "./pages/PrivateRoute"; // Gestion des rôles
import Layout from "./layouts/Layout";

// Pages
import LoginPage from "./pages/LoginPage";
import DashboardPage from "./pages/DashboardPage";
import ProfilePage from "./pages/ProfilePage";
import UserPage from "./pages/UserPage";
import EtudiantsPage from "./pages/EtudiantsPage";
import EtudiantDetailPage from "./pages/EtudiantDetailPage";
import EnseignantsPage from "./pages/EnseignantsPage";
import EnseignantDetailPage from "./pages/EnseignantDetailPage";
import StagiairesPage from "./pages/StagiairesPage";
import StagiaireDetailPage from "./pages/StagiaireDetailPage";
import EnseignantsPrivatePage from "./pages/EnseignantsprivatePage";

function App() {
  return (
    <ChakraProvider>
      <Router>
        <Routes>
          {/* --------- Page login publique --------- */}
          <Route path="/login" element={<LoginPage />} />

          {/* --------- Redirection racine --------- */}
          <Route path="/" element={<Navigate to="/dashboard" replace />} />

          {/* ----------------- PAGES ADMIN ----------------- */}
          <Route
            path="/dashboard"
            element={
              <PrivateRoute allowedRoles={["admin"]}>
                <Layout>
                  <DashboardPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/etudiants"
            element={
              <PrivateRoute allowedRoles={["admin", "enseignant"]}>
                <Layout>
                  <EtudiantsPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/etudiants/:id"
            element={
              <PrivateRoute allowedRoles={["admin", "etudiant", "enseignant"]}>
                <Layout>
                  <EtudiantDetailPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/enseignants"
            element={
              <PrivateRoute allowedRoles={["admin"]}>
                <Layout>
                  <EnseignantsPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/enseignants/:id"
            element={
              <PrivateRoute allowedRoles={["admin", "enseignant","etudiant"]}>
                <Layout>
                  <EnseignantDetailPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/stagiaires"
            element={
              <PrivateRoute allowedRoles={["admin"]}>
                <Layout>
                  <StagiairesPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/stagiaires/:id"
            element={
              <PrivateRoute allowedRoles={["admin", "stagiaire"]}>
                <Layout>
                  <StagiaireDetailPage />
                </Layout>
              </PrivateRoute>
            }
          />

          {/* ----------------- PAGES UTILISATEURS ----------------- */}
          <Route
            path="/user-page"
            element={
              <PrivateRoute allowedRoles={["etudiant", "stagiaire"]}>
                <Layout>
                  <UserPage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/profile"
            element={
              <PrivateRoute
                allowedRoles={["admin", "etudiant", "enseignant", "stagiaire"]}
              >
                <Layout>
                  <ProfilePage />
                </Layout>
              </PrivateRoute>
            }
          />
          <Route
            path="/enseignant-page"
            element={
              <PrivateRoute allowedRoles={["enseignant"]}>
                <Layout>
                  <EnseignantsPrivatePage />
                </Layout>
              </PrivateRoute>
            }
          />

          {/* ----------------- REDIRECTION ROUTE INCONNUE ----------------- */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </Router>
    </ChakraProvider>
  );
}

export default App;
