# 📋 Gestion des Appels d'Offres - Backend Laravel

## ✅ Installation terminée !

Le système de gestion des appels d'offres a été créé avec succès !

## 🎯 Ce qui a été créé

### Backend Laravel

1. **Modèle** : `App\Models\AppelOffre`
2. **Migration** : Table `appel_offres` créée ✅
3. **Controller API** : `App\Http\Controllers\Api\AppelOffreController`
4. **Controller Admin** : `App\Http\Controllers\Admin\AdminAppelOffreController`
5. **Vues Admin** :
   - Liste des appels d'offres
   - Formulaire de création/édition

### Routes créées

**API REST** :
- `GET /api/appel-offres` - Liste tous les appels d'offres
- `GET /api/appel-offres?status=active` - Appels d'offres actifs
- `GET /api/appel-offres?status=closed` - Appels d'offres fermés
- `GET /api/appel-offres/{id}` - Détails d'un appel d'offres

**Admin** :
- `GET /admin/appel-offres` - Liste
- `GET /admin/appel-offres/create` - Formulaire de création
- `POST /admin/appel-offres` - Créer
- `GET /admin/appel-offres/{id}/edit` - Formulaire d'édition
- `PUT /admin/appel-offres/{id}` - Mettre à jour
- `DELETE /admin/appel-offres/{id}` - Supprimer

## 📊 Structure de la table

| Champ | Type | Description |
|-------|------|-------------|
| `id` | INT | ID auto-incrémenté |
| `reference` | VARCHAR | Ex: AO-SAR-2026-001 (unique) |
| `title` | VARCHAR | Titre (français) |
| `title_en` | VARCHAR | Titre (anglais) |
| `description` | TEXT | Description (français) |
| `description_en` | TEXT | Description (anglais) |
| `category` | ENUM | equipment, services, supplies, works |
| `budget` | VARCHAR | Budget estimé (ex: 150 000 000 FCFA) |
| `deadline` | DATE | Date limite de soumission |
| `publish_date` | DATE | Date de publication |
| `status` | ENUM | active, closed |
| `documents` | JSON | [{name, size, path}] |

## 🚀 Comment utiliser

### 1. Accéder à l'admin

```
http://10.113.245.36:8000/admin
```

Vous verrez maintenant un onglet **"Appels d'Offres"** dans la navigation.

### 2. Créer un appel d'offres

1. Cliquez sur "Appels d'Offres"
2. Cliquez sur "+ Nouvel Appel d'Offres"
3. Remplissez le formulaire :
   - Référence (ex: AO-SAR-2026-001)
   - Titre français
   - Titre anglais (optionnel)
   - Description française
   - Description anglaise (optionnelle)
   - Catégorie
   - Budget
   - Date de publication
   - Date limite
   - Statut
   - Documents (PDF, DOCX, XLSX)
4. Cliquez sur "Créer l'appel d'offres"

### 3. Voir sur le site web

Les appels d'offres apparaissent automatiquement sur :
```
http://10.113.245.36:3000/fr/appel-offres/
http://10.113.245.36:3000/en/appel-offres/ (en anglais)
```

## 📝 Gestion des documents

### Upload de documents

Lors de la création/édition :
1. Cliquez sur "Choisir des fichiers"
2. Sélectionnez plusieurs fichiers (Ctrl+clic)
3. Formats acceptés : PDF, DOC, DOCX, XLS, XLSX
4. Les fichiers sont stockés dans `storage/app/public/appel-offres/`

### Téléchargement

Les utilisateurs peuvent télécharger les documents directement depuis le site web en cliquant sur l'icône de téléchargement.

## 🎨 Catégories disponibles

| Code | Français | Anglais |
|------|----------|---------|
| `equipment` | Équipements | Equipment |
| `services` | Services | Services |
| `supplies` | Fournitures | Supplies |
| `works` | Travaux | Works |

## 🔄 Statuts

### Active
- Appel d'offres en cours
- Date limite non atteinte
- Badge vert
- Bouton "Soumettre une offre" visible

### Closed
- Appel d'offres terminé
- Date limite dépassée ou clôturé manuellement
- Badge gris
- Pas de bouton de soumission

### Urgent
- Automatiquement si date limite < 7 jours
- Badge rouge avec animation pulse
- Visible dans l'admin et sur le site

## 📱 Fonctionnalités

### Frontend (site web)

✅ Affichage bilingue (FR/EN)  
✅ Onglets Actifs/Fermés  
✅ Badge urgent si < 7 jours  
✅ Téléchargement des documents  
✅ Informations complètes (budget, dates, description)  
✅ Design responsive  
✅ Chargement depuis l'API Laravel  

### Backend (admin)

✅ Liste paginée des appels d'offres  
✅ Statistiques (Total, Actifs, Urgents)  
✅ Création/Édition/Suppression  
✅ Upload multiple de documents  
✅ Gestion des versions FR/EN  
✅ Indicateurs visuels (badges, couleurs)  

## 🧪 Test complet

### 1. Créer un appel d'offres test

```
http://10.113.245.36:8000/admin/appel-offres
```

Créez un appel d'offres avec :
- Référence: AO-SAR-2026-TEST
- Titre: Test de fourniture
- Catégorie: Fournitures
- Budget: 50 000 000 FCFA
- Date limite: Dans 15 jours
- Statut: Actif
- Uploadez quelques fichiers PDF

### 2. Vérifier l'API

```bash
curl http://10.113.245.36:8000/api/appel-offres
```

Vous devriez voir votre appel d'offres dans le JSON.

### 3. Vérifier sur le site

```
http://10.113.245.36:3000/fr/appel-offres/
```

Votre appel d'offres devrait apparaître dans l'onglet "Actifs" !

### 4. Tester le téléchargement

Cliquez sur l'icône de téléchargement d'un document. Le PDF devrait s'ouvrir.

### 5. Tester la traduction

Changez la langue du site en EN. Les titres/descriptions en anglais devraient s'afficher.

## 📁 Stockage des fichiers

Les documents sont stockés dans :
```
portail-sar-backend/storage/app/public/appel-offres/
```

Pour qu'ils soient accessibles publiquement, assurez-vous que le lien symbolique existe :
```bash
php artisan storage:link
```

## 🔍 Maintenance

### Fermer automatiquement les AO expirés

Vous pouvez créer une commande artisan pour fermer automatiquement les appels d'offres dont la deadline est dépassée.

### Nettoyer les anciens AO

Pour supprimer les appels d'offres fermés depuis plus d'un an, etc.

## 🎉 Félicitations !

Vous avez maintenant un système complet de gestion des appels d'offres :

✅ **Admin Laravel** - Interface de gestion complète  
✅ **API REST** - Données accessibles  
✅ **Frontend Next.js** - Affichage public automatique  
✅ **Upload de documents** - Gestion des fichiers  
✅ **Bilingue** - FR/EN automatique  
✅ **Responsive** - Fonctionne sur tous les appareils  

---

**Accédez à l'admin maintenant** : http://10.113.245.36:8000/admin/appel-offres 🚀
