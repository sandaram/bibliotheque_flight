<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formations — V4 Vue.js</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- Alternative 2 : CDNJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vue/3.4.21/vue.global.prod.min.js"></script>
</head>
<body>
    <div id="app">
        <header>
            <h1>Nos formations</h1>
            <p>V4 — interface générée par Vue.js, données via l'API REST</p>
        </header>

        <!-- Formulaire d'ajout mis en forme -->
        <section class="section-form">
            <form @submit.prevent="ajouterFormation" class="form-ajout">
                <h3>Ajouter une formation</h3>
                <div class="form-group">
                    <input type="text" v-model="nouvelleFormation.titre" placeholder="Titre de la formation" required>
                    <select v-model="nouvelleFormation.niveau">
                        <option value="L1">L1</option>
                        <option value="L2">L2</option>
                        <option value="L3">L3</option>
                    </select>
                </div>
                <textarea v-model="nouvelleFormation.description" placeholder="Description courte..." rows="3" required></textarea>
                <button type="submit" class="btn-submit">Ajouter la formation</button>
            </form>
        </section>

        <!-- Barre de filtre et de recherche -->
        <nav class="filtres">
            <input type="search" v-model="recherche" placeholder="Rechercher par titre..." class="input-search">
            <div class="group-boutons">
                <button v-for="n in niveaux" :key="n"
                        :class="{ actif: n === filtre }"
                        @click="filtre = n">{{ n }}</button>
            </div>
        </nav>

        <p v-if="erreur" class="message erreur">{{ erreur }}</p>
        <p v-else-if="chargement" class="message">Chargement…</p>

        <main v-else class="liste">
            <formation-card v-for="f in formationsFiltrees" :key="f.id" :formation="f" />
        </main>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>