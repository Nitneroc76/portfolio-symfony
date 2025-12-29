<?php

namespace App\Service;

use App\Model\Project;

class ProjectService
{
    private array $projects;

    public function __construct()
    {
        $this->projects = $this->initializeProjects();
    }

    public function getAllProjects(): array
    {
        return $this->projects;
    }

    public function getProjectById(string $id): ?Project
    {
        foreach ($this->projects as $project) {
            if ($project->getId() === $id) {
                return $project;
            }
        }
        return null;
    }

    public function getProjectsByCategory(string $category): array
    {
        return array_filter($this->projects, function($project) use ($category) {
            return $project->getCategory() === $category;
        });
    }

    private function initializeProjects(): array
    {
        return [
            new Project(
                id: 'rpg-unity',
                title: 'RPG Unity/C# - Projet personnel',
                shortDescription: 'Développement d\'un jeu vidéo RPG multijoueur inspiré de l\'univers d\'Ankama. Plateforme PC avec démo disponible prochainement.',
                image: 'images/projects/rpg/unityJeu.png',
                externalLink: null,
                githubLink: '',
                downloadLink: null,
                technologies: ['Unity', 'C#', 'MySQL', 'PHP', 'REST API'],
                carouselImages: [
                    'images/projects/rpg/unityJeu.png',
                    'images/projects/rpg/rpgChoixNiveau.png',
                    'images/projects/rpg/rpgInventaire.png',
                    'images/projects/rpg/rpgMetiers.png',
                    'images/projects/rpg/rpgTalent.png'
                ],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Développement d\'un jeu vidéo RPG tactique multijoueur inspiré de l\'univers d\'Ankama (Dofus/Wakfu). 
                    Le projet utilise Unity et C# pour créer une expérience de jeu immersive avec un système de combat tactique avec PA/PM généré toutes les secondes.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Unity 2022+</strong> - Moteur de jeu principal
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">C#</strong> - Langage de programmation
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">MySQL</strong> - Base de données pour la persistance
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">REST API PHP</strong> - Communication client-serveur et gestion BDD
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Architecture Hybrid</strong> - MonoBehaviour + ScriptableObjects
                        </div>
                    </div>

                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Système de combat tactique avec PA/PM
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Gestion de personnages et progression
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Système de sorts et compétences
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Multijoueur en ligne (PvP et PvE)
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Gestion d\'inventaire et crafting
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Donjons et instances
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Ce projet personnel me permet de développer mes compétences en architecture logicielle, 
                    en développement de jeux vidéo et en gestion de projet complexe. Il illustre ma capacité à 
                    mener un projet de A à Z avec des défis techniques variés.</p>
                ',
                category: 'game'
            ),

            new Project(
                id: 'live-app',
                title: 'Application Reconversion Professionnelle',
                shortDescription: 'Application C# WPF de gestion et suivi des actions de recherche d\'emploi développée pour un institut de reconversion professionnelle',
                image: 'images/projects/formation/FormationHub.png',
                externalLink: null,
                githubLink: 'https://github.com/Nitneroc76?tab=repositories',
                downloadLink: 'https://crequier.fr/download/LIVE-v1.0.0.zip',
                technologies: ['C#', 'WPF', '.NET', 'PHP', 'MySQL', 'REST API', 'JWT'],
                carouselImages: [
                    'images/projects/formation/FormationHub.png',
                    'images/projects/formation/FormationLogin.png',
                    'images/projects/formation/FormationActions.png',
                    'images/projects/formation/FormationPlanning.png',
                    'images/projects/formation/FormationProjetPro.png'
                ],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Application développée pour un organisme de formation qui accompagne les personnes dans leur reconversion professionnelle.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Frontend</strong> : C# WPF (Windows Presentation Foundation)
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Backend</strong> : PHP avec REST API
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Base de données</strong> : MySQL
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Authentification</strong> : JWT (JSON Web Tokens)
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Méthodologie</strong> : Architecture MVC
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Gestion des utilisateurs</strong> : Authentification sécurisée avec JWT, gestion des profils (50 étudiants + 10 formateurs)
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Suivi des actions</strong> : 22 champs de données par action, organisation hebdomadaire sur 18 semaines
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Tableau de bord</strong> : Visualisation des statistiques et progression
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Gestion des plannings</strong> : Système de gestion des emplois du temps
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Suivi des anciens</strong> : Module de suivi des anciens étudiants
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">CRUD complet</strong> : Création, lecture, mise à jour et suppression des données
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>L\'application permet un suivi efficace de ~50 étudiants répartis en 4 groupes, 
                    facilitant le travail des formateurs et améliorant l\'accompagnement des personnes en reconversion professionnelle.</p>
                ',
                category: 'appli'
            ),

            new Project(
                id: 'portfolio-angular',
                title: 'Application Angular',
                shortDescription: 'Portfolio développé avec Angular 19 en utilisant les dernières fonctionnalités du framework.',
                image: 'images/angular.png',
                externalLink: 'https://crequier.fr',
                githubLink: 'https://github.com/Nitneroc76/portfolio-angular',
                downloadLink: null,
                technologies: ['Angular', 'TypeScript', 'SCSS'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Site web moderne et responsive présentant mon parcours professionnel, mes compétences et mes projets. 
                    Développé avec Angular 19 en utilisant les dernières fonctionnalités du framework.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Angular 19</strong> - Framework frontend avec Standalone Components
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">TypeScript</strong> - Langage de programmation typé
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">SCSS</strong> - Styles et animations CSS avancées
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Design moderne et responsive
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Navigation fluide entre les sections
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Présentation détaillée des projets
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Formulaire de contact
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Créer une vitrine professionnelle simple et efficace pour présenter mon parcours, 
                    mes compétences techniques et mes réalisations.</p>
                ',
                category: 'web'
            ),

            new Project(
                id: 'portfolio-symfony',
                title: 'Application Symfony',
                shortDescription: 'Plateforme de gestion développée avec Symfony et PHP, intégrant un système d\'authentification robuste et une gestion de base de données complexe.',
                image: 'images/symfony.png',
                externalLink: 'https://symfony.crequier.fr',
                githubLink: 'https://github.com/Nitneroc76/portfolio-symfony',
                downloadLink: null,
                technologies: ['Symfony', 'PHP', 'Twig', 'MySQL'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Application web développée avec le framework Symfony, démontrant la maîtrise du développement backend PHP moderne 
                    et l\'utilisation des meilleures pratiques de développement.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Symfony</strong> - Framework PHP
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">PHP</strong> - Langage backend
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Twig</strong> - Moteur de templates
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">MySQL</strong> - Base de données
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Design moderne et responsive
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Navigation fluide entre les sections
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Présentation détaillée des projets
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Formulaire de contact
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Créer une vitrine professionnelle simple et efficace pour présenter mon parcours, 
                    mes compétences techniques et mes réalisations.</p>
                ',
                category: 'web'
            ),

            new Project(
                id: 'portfolio-kotlin',
                title: 'Application Kotlin/Spring',
                shortDescription: 'Portfolio développé avec Kotlin/Spring, découverte de Kotlin tout en faisant un portfolio.',
                image: 'images/kotlin.png',
                externalLink: 'https://portfolio-kotlin.onrender.com/',
                githubLink: 'https://github.com/Nitneroc76/portfolio-kotlin',
                downloadLink: null,
                technologies: ['Kotlin', 'Spring Boot', 'Thymeleaf'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Exploration de Kotlin et Spring Boot à travers la création d\'un portfolio dynamique. 
                    Ce projet m\'a permis de découvrir l\'écosystème Kotlin et ses avantages pour le développement backend.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Kotlin</strong> - Langage moderne pour la JVM
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Spring Boot</strong> - Framework backend
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Thymeleaf</strong> - Moteur de templates
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Application web dynamique
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Utilisation des fonctionnalités Kotlin
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Intégration Spring Boot
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Apprendre Kotlin et Spring Boot tout en créant un projet concret et fonctionnel.</p>
                ',
                category: 'web'
            ),

            new Project(
                id: 'enedis-java',
                title: 'Application Java/Spring',
                shortDescription: 'Application d\'entreprise Enedis construite avec Spring MVC, utilisant les meilleures pratiques de développement J2E et WebMethod.',
                image: 'images/enedis.png',
                externalLink: 'https://www.enedis.fr/',
                githubLink: null,
                downloadLink: null,
                technologies: ['Java', 'Spring MVC', 'WebMethod', 'J2E'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Application professionnelle développée chez Capgemini pour Enedis, gérant les interfaces inter et intra-entreprise. 
                    Projet d\'envergure utilisant les technologies J2E et WebMethod pour assurer la communication entre systèmes.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Java</strong> - Langage de programmation
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Spring MVC</strong> - Framework web
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">WebMethod</strong> - Plateforme d\'intégration
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">J2E</strong> - Architecture d\'entreprise
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Développement inter/intra en WebMethod et J2E
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Maintien en condition opérationnelle
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Tests automatisés
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Transition vers méthodologie Agile
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Assurer la communication entre les systèmes d\'information d\'Enedis et maintenir la qualité opérationnelle des applications critiques.</p>
                ',
                category: 'web'
            ),

            new Project(
                id: 'ecoconception',
                title: 'Outil d\'éco-conception',
                shortDescription: 'Création d\'un outil d\'évaluation d\'éco-conception logicielle sur une application J2E, développé lors de mon expérience chez Capgemini.',
                image: 'images/ecoconception.png',
                externalLink: null,
                githubLink: null,
                downloadLink: null,
                technologies: ['Java', 'J2E', 'Éco-conception'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Outil d\'évaluation permettant de mesurer l\'impact environnemental des applications J2E. 
                    Développé dans le cadre de mon engagement pour un développement logiciel responsable chez Capgemini.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Java</strong> - Langage de programmation
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">J2E</strong> - Architecture d\'entreprise
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Évaluation de l\'impact environnemental
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Analyse des applications J2E
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Recommandations d\'optimisation
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Sensibiliser aux enjeux de l\'éco-conception logicielle et fournir des outils concrets pour réduire l\'impact environnemental des applications.</p>
                ',
                category: 'tool'
            ),

            new Project(
                id: 'android-game',
                title: 'Développement Android',
                shortDescription: 'Expérience en développement d\'applications mobiles Android lors de mes études. Il s\'agissait d\'un simple jeu sous forme de Space Invaders.',
                image: 'images/android.png',
                externalLink: null,
                githubLink: null,
                downloadLink: null,
                technologies: ['Android', 'Java'],
                carouselImages: [],
                fullDescription: '
                    <h3>🎮 Présentation du projet</h3>
                    <p>Projet universitaire de création d\'un jeu mobile inspiré du classique Space Invaders. 
                    Ce projet m\'a permis de découvrir le développement mobile Android et la gestion des interactions tactiles.</p>
                    
                    <br>
                    <h3>🔧 Technologies utilisées</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Android SDK</strong> - Plateforme de développement mobile
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            <strong style="color: #e2e8f0;">Java</strong> - Langage de programmation
                        </div>
                    </div>
                    
                    <br>
                    <h3>✨ Fonctionnalités principales</h3>
                    <div style="padding-left: 0; margin: 1rem 0;">
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Gameplay type Space Invaders
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Contrôles tactiles
                        </div>
                        <div style="padding-left: 5rem; margin-bottom: 0.8rem; position: relative; color: #cbd5e1;">
                            <span style="position: absolute; left: 2.5rem; color: #818cf8; font-size: 1.2rem; font-weight: bold;">→</span>
                            Gestion des collisions et score
                        </div>
                    </div>
                    
                    <br>
                    <h3>🎯 Objectifs du projet</h3>
                    <p>Découvrir le développement mobile Android et créer un jeu simple mais fonctionnel dans le cadre de mes études.</p>
                ',
                category: 'mobile'
            ),
        ];
    }
}