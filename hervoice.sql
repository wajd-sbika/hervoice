-- ============================================
-- HerVoice - Base de données
-- Créer la base : hervoice
-- ============================================

CREATE DATABASE IF NOT EXISTS hervoice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hervoice;

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    couleur VARCHAR(20) DEFAULT '#C2185B',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (nom, couleur) VALUES
('Travail / Emploi', '#C2185B'),
('Espace public', '#7B1FA2'),
('Éducation', '#1565C0'),
('Famille', '#FF6F00'),
('Santé', '#2E7D32'),
('Réseaux sociaux', '#00838F'),
('Autre', '#5D4037');

-- Table des témoignages
CREATE TABLE temoignages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT NOT NULL,
    pays VARCHAR(100) DEFAULT 'Tunisie',
    ville VARCHAR(100) DEFAULT NULL,
    contenu TEXT NOT NULL,
    statut ENUM('en_attente','approuve','rejete') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

-- Données de démonstration
INSERT INTO temoignages (categorie_id, pays, ville, contenu, statut) VALUES
(1, 'Tunisie', 'Tunis', 'Promue moins vite que mon collègue masculin avec le même poste et les mêmes résultats. Personne n\'en parle ouvertement.', 'approuve'),
(3, 'Tunisie', 'Sfax', 'Mon professeur m\'a dit que l\'informatique c\'est pour les garçons. Je suis aujourd\'hui développeuse senior.', 'approuve'),
(2, 'Tunisie', 'Gabès', 'Harcèlement quotidien dans les transports. J\'ai changé mes horaires pour éviter ça. Ce n\'est pas normal.', 'approuve'),
(1, 'Algérie', 'Alger', 'Mon salaire est inférieur de 30% à celui de mon collègue masculin pour exactement le même travail.', 'approuve'),
(4, 'Maroc', 'Casablanca', 'Ma famille a refusé que je continue mes études supérieures. Mes frères, eux, ont eu toutes les chances.', 'approuve'),
(5, 'Tunisie', 'Sousse', 'Le médecin ne m\'a pas prise au sérieux. Il a dit que c\'était du stress. C\'était en réalité une maladie grave.', 'approuve');

-- Table admin
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin par défaut : admin / HerVoice2024!
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Table ressources
CREATE TABLE ressources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    lien VARCHAR(500),
    type ENUM('juridique','association','lecture','outil') DEFAULT 'association',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO ressources (titre, description, lien, type) VALUES
('Convention CEDAW', 'Convention sur l\'élimination de toutes les formes de discrimination à l\'égard des femmes - ONU', 'https://www.ohchr.org/fr/instruments-mechanisms/instruments/convention-elimination-all-forms-discrimination-against-women', 'juridique'),
('Code du Travail Tunisien', 'Articles relatifs à l\'égalité salariale et à la non-discrimination au travail', 'http://www.legislation.tn', 'juridique'),
('ATFD - Association Tunisienne des Femmes Démocrates', 'Organisation féministe qui lutte pour les droits des femmes en Tunisie depuis 1989', 'https://www.atfd.org.tn', 'association'),
('ONU Femmes Tunisie', 'Entité des Nations Unies dédiée à l\'égalité des sexes en Tunisie', 'https://tunisia.unwomen.org', 'association'),
('Le Deuxième Sexe - Simone de Beauvoir', 'Oeuvre fondamentale du féminisme moderne', '#', 'lecture'),
('Feminism Is for Everybody - Bell Hooks', 'Introduction accessible aux idées féministes', '#', 'lecture');
