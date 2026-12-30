ALPSTOALPS PREMIUM V2.3.0 — INSTALLATION, RÉSERVATION ET SEO
=================================================================
Mise à jour de la V2.2.0 (même dossier alpstoalps-premium).
Téléphone professionnel par défaut : +33 6 46 19 54 62.
Le ZIP est un thème, pas un plugin. Chauffeur commercial n'est pas
inclus : conserver l'extension et la licence déjà achetées.

NOUVEAUTÉS V2.3 : catalogue complet sur la page Trajets, recherche et navigation par langue, retrait du texte générique sur les illustrations sans toucher aux crédits individuels. Aucun changement de données, URL ou configuration Chauffeur.

1. INSTALLER SANS PERDRE LE SITE
- Sauvegarder la base de données et les fichiers, idéalement tester
  sur un staging. Garder la V2 en secours.
- Apparence > Thèmes > Ajouter > Téléverser un thème.
- Choisir alpstoalps-premium-v2.3.0.zip et remplacer la V2 existante.
- Ne pas réinitialiser Chauffeur ni effacer les pages existantes.
- Ouvrir Apparence > AlpsToAlps Studio.
- Vérifier le téléphone affiché, le modifier si une ancienne valeur
  a été enregistrée. Ajouter l'e-mail professionnel confirmé.
- Vider le cache après la mise à jour.

2. FAIRE FONCTIONNER CHAUFFEUR
Le thème emploie le shortcode natif vérifié dans la source 10.1 :
[chbs_booking_form booking_form_id="ID"]
Un formulaire publié unique est automatiquement détecté lorsqu'il
n'existe pas de configuration précédente. Avec plusieurs formulaires,
choisir le bon dans Studio. Le formulaire EN est le secours.
Le tableau de diagnostic détecte : extension, formulaires, présence
de clé Google Maps (pas sa validité), véhicules, règles de prix et
lieux fixes. Il ne modifie aucun réglage de l'extension.

Si le formulaire ne s'affiche pas :
a) Extensions : activer Chauffeur Booking System for WordPress.
b) Chauffeur > Booking Forms : créer/publier le formulaire réel, ou
   sélectionner un formulaire publié existant. Ne pas dupliquer
   inutilement une configuration active.
c) Vérifier licence et réglages Google Maps dans Chauffeur : clé
   autorisée pour le domaine réel et services demandés par l'extension.
d) Configurer les services, zones autorisées, disponibilités,
   véhicules et capacités réels, tarifs et taxes validés, suppléments
   et modes de paiement. La valeur de chaque paramètre dépend
   de votre activité : aucune valeur commerciale n'est inventée.
e) Dans Studio sélectionner le formulaire, enregistrer, ouvrir
   l'accueil et deux pages de trajets en navigation privée.
f) Tester choix d'adresse, date, trajet, devis, véhicule, coordonnées,
   paiement en mode test, e-mail et présence dans le gestionnaire
   de réservations. Ne pas utiliser une carte réelle pour la recette.
g) Si formulaire vide ou erreur, le téléphone reste disponible.
   Vérifier les logs serveur et la console du navigateur sur staging.
   Les pages avec réservation et les appels AJAX peuvent nécessiter
   une exclusion de cache selon la documentation du plugin.
h) Les textes internes du plugin nécessitent ses traductions et/ou
   sa configuration multilingue. Les contenus du thème sont traduits.
   Tester séparément les six versions.

Option : si Chauffeur contient des lieux fixes publiés compatibles
avec votre formulaire, les associer dans Studio. Une paire valide
préremplit départ/arrivée sur les pages correspondantes. Les IDs
spécifiques d'une page ont priorité. Ne pas associer des lieux qui
ne sont pas réellement autorisés dans le formulaire.

3. CRÉER ET PUBLIER LES PAGES
1 362 entrées candidates, 227 sujets x 6 langues (EN, FR, DE, NL, IT, ES).
- 1 accueil, 3 répertoires, 4 pays, 6 pages de services,
  10 aéroports, 64 stations, 139 trajets distincts.
- Les variantes linguistiques sont des pages WordPress éditables.
- Le catalogue élargit la V2 (France, Suisse, Italie, Autriche).
  Voir catalogue-seo.csv : URLs proposées, métas, liens et priorité.
- Importer les brouillons par langue ou les six d'un clic.
  Laisser l'écran ouvert : lots de 8, reprise possible après coupure.
  Les pages de la V2 et les URLs existantes ne sont pas écrasées.
- Studio > Publier les pages validées : choisir la langue, vérifier
  les brouillons, cocher les pages approuvées, confirmer, publier.
  Une page de langue parente doit être publiée avant ses filles.
- Les pages prioritaires FR/EN sont identifiées dans le CSV
  (priorité éditoriale, pas des volumes de recherche mesurés).
  Commencer par les offres réelles et les trajets les plus importants.
- Les pages d'autres pays sont des candidates, pas un engagement
  que votre société peut déjà effectuer tous les trajets.
- Les liens cliquables et hreflang sont ajoutés pour les pages
  publiées seulement. Le répertoire liste toutes les destinations
  publiées pertinentes par pays ou aéroport.
- Configurer l'accueil EN dans Réglages > Lecture après validation
  de la migration d'URL. Ne pas modifier les permaliens déjà actifs
  sans redirections. Le thème privilégie l'accueil racine de la
  langue principale pour limiter les duplications.
- Les visuels locaux sont illustratifs, pas des photos documentaires
  des stations ni du parc réel. Remplacer par vos propres photos.

4. RECETTE SEO ET PLAN POUR CONCURRENCER LES AUTRES SITES
Le SEO technique comprend titres, descriptions éditables, maillage,
HTML sémantique, hreflang réciproque des versions publiées, canonical,
Open Graph, Organization avec le téléphone, WebPage et BreadcrumbList.
Le sitemap natif ou le plugin SEO actif recense les pages publiques.
Éviter de cumuler plusieurs plugins SEO. Tester les éventuels conflits
avec Polylang/WPML et le plugin SEO choisi.
- Connecter le domaine à Google Search Console via la méthode
  choisie par le propriétaire. Vérifier que Réglages > Lecture
  n'empêche pas l'indexation et soumettre le sitemap réel.
- Inventorier les URLs déjà indexées ; préserver ou rediriger en 301
  celles dont la migration est nécessaire. Vérifier 404 et canonicals.
- Enrichir les pages avec des informations de première main:
  prise en charge réelle, capacité, bagages, retards, zone/couverture,
  tarifs réels ou devis en temps réel, photos, politiques vérifiées.
- Surveiller les requêtes FR/EN prioritaires dans Search Console.
  Mesurer clics qualifiés, demandes, ventes, conversion et erreurs.
- Développer des liens éditoriaux honnêtes depuis hébergeurs,
  partenaires, offices de tourisme et guides. Ne pas acheter de
  réseaux de backlinks ni publier de pages artificielles en masse.
- Renseigner les mentions légales, confidentialité, cookies et CGV
  réelles selon le pays d'établissement et les obligations applicables.
  Ces informations doivent venir de l'exploitant et n'ont pas été
  inventées. Vérifier le consentement avant les traceurs nécessaires.
- Compter sur le devis et la réservation réels, pas sur des avis,
  prix, délais, garanties ou disponibilités fictifs.
- Tester téléphone, formulaires, mobile, liens, images, accessibilité,
  robots, sitemap et performance via PageSpeed Insights après mise
  en ligne. Aucun score ni classement n'est garanti.

Documentation utile :
Google Search Central, politiques anti-spam :
https://developers.google.com/search/docs/essentials/spam-policies
Versions linguistiques :
https://developers.google.com/search/docs/specialty/international/localized-versions
Conseils pour sites internationaux :
https://developers.google.com/search/docs/specialty/international/managing-multi-regional-sites

LIMITES DE LA LIVRAISON
Ce ZIP a été construit et contrôlé statiquement hors serveur.
La connexion à la console WordPress et la configuration en situation
réelle, la validation de toutes les traductions, le test des tarifs,
de Maps et du paiement nécessitent l'accès au site/staging.
Le contenu est un catalogue éditorial à vérifier avant indexation.
Le thème ne garantit pas la première place Google.

V2.4 — Intégration progressive Chauffeur : mode test administrateur par défaut, activation publique manuelle. Le mode devis natif affiche une note claire avant le formulaire. Les logos de paiement et le lien Avis Google s’affichent uniquement après validation dans Studio. Aucun avis, score ni paiement activé artificiellement.

V2.5 — Catalogue voyageurs : retrait des compteurs publics de pages, accès par aéroport avec panneaux déroulants et recherche instantanée. Les URL, langues, pages déjà publiées, crédits photo, réglages Chauffeur, SEO et paiement restent inchangés. Tous les liens sont rendus en HTML même avant ouverture des panneaux.

V2.6 — Contact et confiance : e-mail affiché dans l’en-tête et le pied de page, lien WhatsApp et bouton flottant responsive. Logos Visa, Mastercard et American Express réglables. Le mode à bord peut annoncer un paiement en ligne dans le module à venir. Avis Google : emplacement neutre sans note tant que la fiche n’existe pas ; lien et note réelle facultative réglables dans Studio. Aucune modification du paiement, des pages ou de Chauffeur.

V2.7.0 — Mise à jour du thème, sans nouvel import.
- Devis rapide, en six langues : saisie des dates, passagers, bagages,
  ski et sièges enfants, puis message préparé (WhatsApp/e-mail).
  Aucun envoi automatique, prix, prélèvement ou réservation confirmée.
- Capacités et prestations confirmées par le propriétaire ; devis avant paiement.
- Itinéraires : lien Google Maps externe public, estimations sourcées pour
  sept trajets prioritaires, et balisage Service pour les routes.
- Les adresses, traductions, pages et réglages WordPress restent inchangés.
- Chauffeur : test administrateur ; ne pas passer en mode public tant que
  la carte, le calcul du prix et le parcours de paiement ne sont pas validés.
